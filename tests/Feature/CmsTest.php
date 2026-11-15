<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Pages\AboutContent;
use App\Filament\Pages\HomepageContent;
use App\Filament\Pages\PagesContent;
use App\Filament\Resources\Media\Pages\EditMedia;
use App\Filament\Resources\Media\Pages\ListMedia;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\Revision;
use App\Models\Setting;
use App\Models\User;
use App\Support\Preview;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->user = User::factory()->create(['role' => Role::SuperAdmin]);
        $this->user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $this->actingAs($this->user);
    }

    protected function image(string $path, int $width = 400, int $height = 500): string
    {
        Storage::disk('public')->put($path, UploadedFile::fake()->image(basename($path), $width, $height)->get());

        return $path;
    }

    protected function product(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'bespoke'], ['name' => 'Bespoke']);

        return Product::create(['category_id' => $category->id, 'name' => 'Steel Coat', 'slug' => 'steel-coat', 'is_published' => true, ...$attributes]);
    }

    public function test_library_lists_files_uploaded_anywhere(): void
    {
        $this->image('products/coat.jpg');
        $this->image('_v/products/coat-480.webp');

        Livewire::test(ListMedia::class)->assertOk();

        $this->assertDatabaseHas(Media::class, ['path' => 'products/coat.jpg', 'width' => 400, 'height' => 500]);
        $this->assertDatabaseMissing(Media::class, ['path' => '_v/products/coat-480.webp']);
    }

    public function test_files_in_use_cannot_be_deleted(): void
    {
        $path = $this->image('products/coat.jpg');
        $this->product(['image' => $path]);

        Livewire::test(ListMedia::class)
            ->callAction(TestAction::make('delete')->table(Media::firstWhere('path', $path)));

        $this->assertDatabaseHas(Media::class, ['path' => $path]);
        Storage::disk('public')->assertExists($path);
    }

    public function test_unused_files_are_deleted_with_their_copies(): void
    {
        $path = $this->image('library/spare.jpg');
        $this->image('_v/library/spare-480.webp');

        Livewire::test(ListMedia::class)
            ->callAction(TestAction::make('delete')->table(Media::firstWhere('path', $path)));

        $this->assertDatabaseMissing(Media::class, ['path' => $path]);
        Storage::disk('public')->assertMissing([$path, '_v/library/spare-480.webp']);
    }

    public function test_alt_text_is_saved_and_used_on_the_site(): void
    {
        $path = $this->image('products/coat.jpg');
        $this->product(['image' => $path]);
        Livewire::test(ListMedia::class);

        Livewire::test(EditMedia::class, ['record' => Media::firstWhere('path', $path)->getRouteKey()])
            ->fillForm(['alt' => 'Grey three-piece suit on a mannequin'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/products/steel-coat')->assertSee('Grey three-piece suit on a mannequin');
    }

    public function test_image_fields_can_pick_from_the_library(): void
    {
        $path = $this->image('library/look.jpg');
        $product = $this->product(['image' => $this->image('products/coat.jpg')]);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->callAction(TestAction::make('chooseFromLibrary')->schemaComponent('image'), ['paths' => $path])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame($path, $product->fresh()->image);
    }

    public function test_product_preview_shows_unsaved_changes_without_saving(): void
    {
        $product = $this->product(['image' => $this->image('products/coat.jpg'), 'summary' => 'Old summary']);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['summary' => 'Brand new summary'])
            ->callAction('preview')
            ->assertNotified('Preview ready');

        $this->assertSame('Old summary', $product->fresh()->summary);

        $url = Preview::store(['kind' => 'product', 'id' => $product->id, 'data' => [...$product->toArray(), 'summary' => 'Brand new summary']]);
        $this->get($url)->assertOk()->assertSee('Brand new summary')->assertSee('These changes are not live')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/products/steel-coat')->assertDontSee('Brand new summary');
    }

    public function test_new_unpublished_products_can_be_previewed(): void
    {
        Livewire::test(CreateProduct::class)->assertActionExists('preview');

        $url = Preview::store(['kind' => 'product', 'id' => null, 'data' => ['name' => 'Draft Kaftan', 'slug' => 'draft-kaftan', 'image' => $this->image('products/k.jpg')]]);

        $this->get($url)->assertOk()->assertSee('Draft Kaftan');
        $this->get('/products/draft-kaftan')->assertNotFound();
    }

    public function test_homepage_preview_does_not_change_the_live_site(): void
    {
        $home = Setting::group('home');
        $url = Preview::store(['kind' => 'settings', 'group' => 'home', 'page' => 'home', 'data' => [...$home, 'statement' => [...$home['statement'], 'title' => 'A Preview Statement']]]);

        $this->get($url)->assertOk()->assertSee('A Preview Statement');
        $this->get('/')->assertDontSee('A Preview Statement');
        $this->get($url.'?page=contact')->assertOk()->assertSee('Let');

        $home['hero']['slides'] = collect($home['hero']['slides'])->map(fn ($slide, $i) => [...$slide, 'image' => $this->image("home/slide-{$i}.jpg")])->all();
        Setting::put('home', $home);

        Livewire::test(HomepageContent::class)->callAction('preview')->assertNotified('Preview ready');
    }

    public function test_previews_are_private_to_their_editor(): void
    {
        $url = Preview::store(['kind' => 'product', 'id' => null, 'data' => ['name' => 'Secret', 'slug' => 'secret']]);

        $this->actingAs(User::factory()->create(['role' => Role::SuperAdmin]))->get($url)->assertNotFound();
        auth()->logout();
        $this->get($url)->assertNotFound();
    }

    public function test_page_headings_and_seo_are_editable(): void
    {
        $this->get('/contact')->assertSee('Let’s Talk Style.', false);

        Livewire::test(PagesContent::class)
            ->fillForm([
                'contact.title' => 'Come And See Us',
                'contact.seo_title' => 'Visit The Studio',
                'contact.seo_description' => 'Book a fitting in North Legon.',
                'collections.title' => 'Every Piece We Make',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/contact')
            ->assertSee('Come And See Us')
            ->assertSee('<title>Visit The Studio | Onyansani</title>', false)
            ->assertSee('Book a fitting in North Legon.');
        $this->get('/collections')->assertSee('Every Piece We Make');
    }

    public function test_about_headings_are_editable_and_older_saves_keep_working(): void
    {
        // Saved before the heading fields existed.
        Setting::put('about', collect(config('onyansani.about'))->except(['services_title', 'testimonials_title'])->all());
        $this->get('/about')->assertOk()->assertSee('From First Sketch To Final Fitting');

        Livewire::test(AboutContent::class)
            ->assertSchemaStateSet(['services_title' => 'From First Sketch To Final Fitting'])
            ->fillForm(['services_title' => 'What We Make'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/about')->assertSee('What We Make');
    }

    public function test_products_have_their_own_search_title(): void
    {
        $this->product(['image' => $this->image('products/coat.jpg'), 'seo_title' => 'Steel Grey Coat Made In Accra', 'seo_description' => 'Tailored wool coat.']);

        $this->get('/products/steel-coat')
            ->assertSee('<title>Steel Grey Coat Made In Accra | Onyansani</title>', false)
            ->assertSee('Tailored wool coat.');
    }

    public function test_edits_can_be_rolled_back_from_history(): void
    {
        $product = $this->product(['image' => $this->image('products/coat.jpg'), 'summary' => 'First words']);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertActionHidden('history')
            ->fillForm(['summary' => 'Second words'])
            ->call('save');

        $revision = $product->revisions()->first();
        $this->assertSame(['summary'], $revision->changed);
        $this->assertSame($this->user->id, $revision->user_id);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertActionVisible('history')
            ->callAction('history', ['revision' => $revision->id])
            ->assertSchemaStateSet(['summary' => 'First words']);

        $this->assertSame('First words', $product->fresh()->summary);
        // The undone version is kept too.
        $this->assertSame('Second words', $product->revisions()->first()->data['summary']);
    }

    public function test_settings_pages_keep_history(): void
    {
        Livewire::test(PagesContent::class)->fillForm(['contact.title' => 'Version One'])->call('save');
        Livewire::test(PagesContent::class)->fillForm(['contact.title' => 'Version Two'])->call('save');

        $revision = Setting::firstWhere('key', 'pages')->revisions()->first();

        Livewire::test(PagesContent::class)
            ->callAction('history', ['revision' => $revision->id])
            ->assertSchemaStateSet(['contact.title' => 'Version One']);

        $this->get('/contact')->assertSee('Version One');
    }

    public function test_reordering_does_not_fill_history_and_old_versions_are_pruned(): void
    {
        $product = $this->product();

        $product->update(['sort_order' => 5]);
        $this->assertSame(0, $product->revisions()->count());

        foreach (range(1, Product::REVISIONS_KEPT + 5) as $i) {
            $product->update(['summary' => "Edit {$i}"]);
        }

        $this->assertSame(Product::REVISIONS_KEPT, $product->revisions()->count());
        $this->assertSame(Product::REVISIONS_KEPT, Revision::count());
    }
}
