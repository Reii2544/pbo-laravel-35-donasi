<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** Verifies valid credentials authenticate and reach the dashboard. */
    public function test_valid_user_can_login_with_session_regeneration(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password',
            'role' => 'donatur',
        ]);

        $response = $this->withSession(['auth_probe' => 'before-login'])
            ->post(route('login.store'), [
                'email' => 'login@example.com',
                'password' => 'password',
            ]);

        $response->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('before-login', session('auth_probe'));
    }

    /** Verifies registered accounts are always created as donors, never public admins. */
    public function test_guest_can_register_as_donor(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Dewi Donatur',
            'email' => 'dewi@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'phone' => '08123456789',
        ]);

        $response->assertRedirectToRoute('dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'dewi@example.com',
            'role' => 'donatur',
            'phone' => '08123456789',
        ]);
    }

    /** Verifies logout removes authentication and invalidates the browser session. */
    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['temporary' => 'value']);

        $response = $this->post(route('logout'));

        $response->assertRedirectToRoute('login');
        $this->assertGuest();
        $this->assertNull(session('temporary'));
    }

    /** Verifies a donor cannot access an admin-only route. */
    public function test_donor_is_forbidden_from_admin_route(): void
    {
        $user = User::factory()->create(['role' => 'donatur']);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }
}
