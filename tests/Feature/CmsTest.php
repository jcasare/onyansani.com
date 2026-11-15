<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Resources\Media\Pages\EditMedia;
use App\Filament\Resources\Media\Pages\ListMedia;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\User;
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
}
