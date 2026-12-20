<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_accounts_box_is_visible_outside_production(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Akun Demo Pengujian')
            ->assertSee('data-demo-email', false);
    }

    public function test_demo_accounts_box_is_hidden_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Akun Demo Pengujian')
            ->assertDontSee('password123');
    }

    public function test_failed_login_marks_form_for_shake_animation(): void
    {
        $this->followingRedirects()
            ->from(route('login'))
            ->post(route('login.process'), [
                'email' => 'tidak-ada@uji.test',
                'password' => 'salah-total',
            ])
            ->assertOk()
            ->assertSee('Email atau kata sandi tidak sesuai.')
            ->assertSee('login-shake', false);
    }
}
