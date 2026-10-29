<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Product;
use App\Models\User;
use App\Support\PasswordResetLink;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    protected function as(Role $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user);

        return $user;
    }

    public function test_editor_edits_content_but_cannot_delete_or_see_inbox(): void
    {
        $this->as(Role::Editor);
        $product = Product::create(['name' => 'Coat', 'slug' => 'coat']);

        $this->assertTrue(ProductResource::canEdit($product));
        $this->assertFalse(ProductResource::canDelete($product));
        $this->assertFalse(ProductResource::canDeleteAny());
        $this->assertFalse(EnquiryResource::canAccess());
        $this->assertFalse(SubscriberResource::canAccess());
        $this->assertFalse(UserResource::canAccess());
        $this->assertFalse(SiteSettings::canAccess());
    }

    public function test_admin_deletes_content_and_reads_inbox_but_not_users(): void
    {
        $this->as(Role::Admin);
        $product = Product::create(['name' => 'Coat', 'slug' => 'coat']);

        $this->assertTrue(ProductResource::canDelete($product));
        $this->assertTrue(EnquiryResource::canAccess());
        $this->assertFalse(UserResource::canAccess());
        $this->assertFalse(SiteSettings::canAccess());
    }

    public function test_super_admin_manages_everything(): void
    {
        $this->as(Role::SuperAdmin);

        $this->assertTrue(UserResource::canAccess());
        $this->assertTrue(SiteSettings::canAccess());
        $this->assertTrue(EnquiryResource::canAccess());
    }

    public function test_reset_link_is_emailed(): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => Role::Editor]);

        PasswordResetLink::send($user);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_super_admin_invites_a_user_without_a_password(): void
    {
        Notification::fake();
        $this->as(Role::SuperAdmin);

        \Livewire\Livewire::test(\App\Filament\Resources\Users\Pages\CreateUser::class)
            ->fillForm(['name' => 'Ama Editor', 'email' => 'ama@example.com', 'role' => Role::Editor->value, 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $invited = User::where('email', 'ama@example.com')->firstOrFail();
        $this->assertSame(Role::Editor, $invited->role);
        Notification::assertSentTo($invited, ResetPassword::class);
    }

    public function test_forgot_password_page_is_available(): void
    {
        $this->get('/admin/password-reset/request')->assertOk();
    }
}
