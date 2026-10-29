<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Support\Icons;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_published_content_only(): void
    {
        $category = Category::create(['name' => 'Bespoke', 'slug' => 'bespoke']);
        Product::create(['category_id' => $category->id, 'name' => 'Live Coat', 'slug' => 'live-coat']);
        Product::create(['category_id' => $category->id, 'name' => 'Hidden Coat', 'slug' => 'hidden-coat', 'is_published' => false]);
        Post::create(['title' => 'Draft', 'slug' => 'draft', 'is_published' => false]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('products.show', 'live-coat'))
            ->assertDontSee('hidden-coat')
            ->assertDontSee('/journal/draft');
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_robots_in_production_hides_dashboard_and_links_sitemap(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_pages_carry_structured_data_and_share_tags(): void
    {
        $category = Category::create(['name' => 'Bespoke', 'slug' => 'bespoke']);
        Product::create([
            'category_id' => $category->id, 'name' => 'Steel Coat', 'slug' => 'steel-coat',
            'summary' => 'A long coat.', 'price' => 900, 'show_price' => true,
        ]);

        $this->get('/')
            ->assertSee('"@type":"ClothingStore"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('rel="canonical"', false);

        $this->get('/products/steel-coat')
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"priceCurrency":"GHS"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_icon_names_cannot_read_other_files(): void
    {
        $this->assertStringContainsString('<svg', (string) Icons::svg('../../.env'));
        $this->assertStringNotContainsString('APP_KEY', (string) Icons::svg('../../.env'));
    }
}
