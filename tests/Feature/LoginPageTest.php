<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

    public function test_login_page_contains_interactive_feature_simulations(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('id="am-qty"', false)
            ->assertSee('id="sim-stock"', false)
            ->assertSee('id="draft-text"', false)
            ->assertSee('name="remember"', false);
    }

    public function test_user_can_login_with_remember_me_checked(): void
    {
        User::create([
            'name' => 'Pemilik Uji',
            'email' => 'owner-remember@uji.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $this->post(route('login.process'), [
            'email' => 'owner-remember@uji.test',
            'password' => 'password123',
            'remember' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_page_has_coin_machine_widget(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('id="cm-coin"', false)
            ->assertSee('Mesin Cuci Koin');
    }

    public function test_login_page_has_clock_and_floating_background(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('id="login-clock-text"', false)
            ->assertSee('float-item', false)
            ->assertDontSee('login-parallax', false);
    }
}
