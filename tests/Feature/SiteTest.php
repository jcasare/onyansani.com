<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function product(array $attributes = []): Product
    {
        $category = Category::create(['name' => 'Bespoke', 'slug' => 'bespoke', 'is_featured' => true]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Steel Coat',
            'slug' => 'steel-coat',
            'image' => 'products/coat.jpg',
            'variations' => [['label' => 'Navy', 'image' => 'products/navy.jpg', 'note' => null]],
            ...$attributes,
        ]);
    }

    /**
     * @return array<string, string>
     */
    protected function spamGuard(): array
    {
        return ['website' => '', '_rendered' => Crypt::encryptString((string) now()->subSeconds(10)->timestamp)];
    }

    public function test_public_pages_render(): void
    {
        config(['onyansani.features.journal' => true]);
        $product = $this->product();
        Post::create(['title' => 'Hello', 'slug' => 'hello', 'is_published' => true, 'published_at' => now()->subDay()]);

        foreach (['/', '/collections', '/collections/bespoke', '/products/steel-coat', '/journal', '/journal/hello', '/about', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee('Steel Coat')->assertSee('look-'.$product->id, false);
        $this->get('/products/steel-coat')->assertSee('Navy');
    }

    public function test_journal_is_hidden_until_switched_on(): void
    {
        Post::create(['title' => 'Hello', 'slug' => 'hello', 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get('/journal')->assertNotFound();
        $this->get('/journal/hello')->assertNotFound();
        $this->get('/')->assertDontSee('/journal', false);
        $this->get('/sitemap.xml')->assertDontSee('/journal');
    }

    public function test_unpublished_content_is_hidden(): void
    {
        config(['onyansani.features.journal' => true]);
        $this->product(['is_published' => false]);
        Post::create(['title' => 'Draft', 'slug' => 'draft', 'is_published' => false]);
        Post::create(['title' => 'Later', 'slug' => 'later', 'is_published' => true, 'published_at' => now()->addWeek()]);

        $this->get('/products/steel-coat')->assertNotFound();
        $this->get('/journal/draft')->assertNotFound();
        $this->get('/journal/later')->assertNotFound();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_enquiry_is_stored(): void
    {
        $product = $this->product();

        $this->post('/contact', [
            ...$this->spamGuard(),
            'name' => 'Ama Mensah',
            'email' => 'ama@example.com',
            'message' => 'I would like this in navy please.',
            'product_id' => $product->id,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas(Enquiry::class, ['email' => 'ama@example.com', 'product_id' => $product->id]);
    }

    public function test_bots_are_rejected(): void
    {
        $data = ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Buy cheap things now!!'];

        // Honeypot filled
        $this->post('/contact', [...$this->spamGuard(), 'website' => 'http://spam.test', ...$data])->assertSessionHasErrors('form');

        // Submitted instantly
        $this->post('/contact', ['_rendered' => Crypt::encryptString((string) now()->timestamp), ...$data])->assertSessionHasErrors('form');

        // Missing/forged timestamp
        $this->post('/contact', ['_rendered' => 'forged', ...$data])->assertSessionHasErrors('form');

        $this->assertDatabaseCount(Enquiry::class, 0);
    }

    public function test_forms_are_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/newsletter', [...$this->spamGuard(), 'email' => "a{$i}@example.com"]);
        }

        $this->post('/newsletter', [...$this->spamGuard(), 'email' => 'late@example.com'])->assertTooManyRequests();
    }

    public function test_newsletter_does_not_reveal_existing_subscribers(): void
    {
        Subscriber::create(['email' => 'ama@example.com']);

        $this->post('/newsletter', [...$this->spamGuard(), 'email' => 'AMA@example.com'])
            ->assertSessionHas('newsletter', 'You are on the list. Watch your inbox.');

        $this->assertDatabaseCount(Subscriber::class, 1);
    }

    public function test_rich_text_is_sanitised(): void
    {
        $this->product(['description' => '<p>Fine wool</p><script>alert(1)</script><img src=x onerror=alert(1)>']);

        $this->get('/products/steel-coat')
            ->assertSee('Fine wool')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('onerror', false);
    }
}
