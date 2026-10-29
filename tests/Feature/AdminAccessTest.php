<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_only_super_admins_manage_users_and_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Admin]));
        $this->assertFalse(UserResource::canAccess());
        $this->assertFalse(SiteSettings::canAccess());

        $this->actingAs(User::factory()->create(['role' => Role::SuperAdmin]));
        $this->assertTrue(UserResource::canAccess());
        $this->assertTrue(SiteSettings::canAccess());
    }

    public function test_deactivated_users_cannot_enter_the_dashboard(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_two_factor_setup_is_required(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::SuperAdmin])->fresh())
            ->get('/admin')
            ->assertRedirectContains('multi-factor-authentication');
    }

    public function test_two_factor_secrets_are_encrypted_at_rest(): void
    {
        $user = User::factory()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $raw = \DB::table('users')->where('id', $user->id)->value('app_authentication_secret');

        $this->assertNotSame('JBSWY3DPEHPK3PXP', $raw);
        $this->assertSame('JBSWY3DPEHPK3PXP', $user->fresh()->getAppAuthenticationSecret());
    }
}
