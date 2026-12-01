<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginRoutesTest extends TestCase
{
    public function test_homepage_redirects_to_the_admin_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login.admin'));
    }

    public function test_login_shortcut_redirects_to_the_cashier_login(): void
    {
        $this->get(route('login'))
            ->assertRedirect(route('login.kasir'));
    }

    public function test_cashier_login_page_renders_with_role_switching(): void
    {
        $this->get(route('login.kasir'))
            ->assertOk()
            ->assertSee('Masuk ke Sistem')
            ->assertSee('Masuk sebagai Kasir')
            ->assertSee('action="'.route('login.kasir.store').'"', false)
            ->assertSee(route('login.admin'));
    }

    public function test_admin_login_page_renders_with_role_switching(): void
    {
        $this->get(route('login.admin'))
            ->assertOk()
            ->assertSee('Masuk ke Sistem')
            ->assertSee('Masuk sebagai Admin')
            ->assertSee('action="'.route('login.admin.store').'"', false)
            ->assertSee(route('login.kasir'));
    }
}
