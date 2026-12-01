<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sign_in_authenticates_and_redirects_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'username_or_email' => 'admin@example.test',
        ]);

        $this->post(route('login.admin.store'), [
            'username_or_email' => 'admin@example.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_cashier_sign_in_authenticates_and_redirects_to_menu(): void
    {
        $cashier = User::factory()->create([
            'username_or_email' => 'cashier@example.test',
        ]);

        $this->post(route('login.kasir.store'), [
            'username_or_email' => 'cashier@example.test',
            'password' => 'password',
        ])->assertRedirect(route('menu.index'));

        $this->assertAuthenticatedAs($cashier);
        $this->get(route('menu.index'))->assertOk();
    }

    public function test_invalid_password_does_not_authenticate_user(): void
    {
        User::factory()->admin()->create([
            'username_or_email' => 'admin@example.test',
        ]);

        $this->from(route('login.admin'))
            ->post(route('login.admin.store'), [
                'username_or_email' => 'admin@example.test',
                'password' => 'incorrect',
            ])
            ->assertRedirectBackWithErrors([
                'username_or_email' => 'Username/email atau kata sandi tidak valid.',
            ]);

        $this->assertGuest();
    }

    public function test_cashier_cannot_sign_in_through_admin_login(): void
    {
        User::factory()->create([
            'username_or_email' => 'cashier@example.test',
        ]);

        $this->from(route('login.admin'))
            ->post(route('login.admin.store'), [
                'username_or_email' => 'cashier@example.test',
                'password' => 'password',
            ])
            ->assertRedirectBackWithErrors('username_or_email');

        $this->assertGuest();
    }

    public function test_login_requires_username_and_password(): void
    {
        $this->from(route('login.admin'))
            ->post(route('login.admin.store'))
            ->assertRedirectBackWithErrors(['username_or_email', 'password']);

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_admin_login_when_opening_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login.admin'));
    }

    public function test_cashier_cannot_access_admin_only_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertForbidden();

        $this->get(route('menu.manage'))
            ->assertForbidden();
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('login.admin'));

        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited_per_username_and_ip(): void
    {
        $payload = [
            'username_or_email' => 'throttle@example.test',
            'password' => 'incorrect',
        ];

        $this->from(route('login.admin'));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.admin.store'), $payload)
                ->assertRedirectBackWithErrors('username_or_email');
        }

        $this->post(route('login.admin.store'), $payload)
            ->assertTooManyRequests();
    }
}
