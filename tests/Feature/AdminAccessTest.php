<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.sites.index'))->assertRedirect(route('login'));
        $this->get(route('admin.employees.index'))->assertRedirect(route('login'));
        $this->get(route('admin.attendances.index'))->assertRedirect(route('login'));
    }

    public function test_user_without_admin_role_cannot_access_admin_pages(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.sites.index'))->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_management_pages(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.sites.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.employees.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.attendances.index'))->assertOk();
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => 'rahasia-sekali',
        ]);

        $response = $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'rahasia-sekali',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password-salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_non_admin_cannot_log_into_admin_panel(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_USER,
            'password' => 'rahasia-sekali',
        ]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'rahasia-sekali',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_password_is_hashed_in_database(): void
    {
        $user = User::factory()->create(['password' => 'plain-password']);

        $this->assertNotSame('plain-password', $user->fresh()->password);
        $this->assertTrue(password_verify('plain-password', $user->fresh()->password));
    }
}
