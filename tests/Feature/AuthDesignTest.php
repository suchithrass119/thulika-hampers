<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthDesignTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_official_sign_in_uses_login_a_plus(): void
    {
        $html = (string) $this->get('/login')
            ->assertOk()
            ->assertSee('Welcome Back')
            ->assertSee('Administrator sign in')
            ->assertSee('Access your Thulika Hampers administration portal.')
            ->assertSee('Curated gifts for')
            ->assertSee('every special moment')
            ->assertSee('Email address')
            ->assertSee('Enter your email')
            ->assertSee('Enter your password')
            ->assertSee('Forgot password?')
            ->assertSee('Sign In')
            ->assertSee('Secure administrator access')
            ->assertDontSee('Public registration is closed')
            ->assertSee('name="remember"', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('data-auth-form', false)
            ->assertSee(route('login'), false)
            ->getContent();

        $this->assertDoesNotMatchRegularExpression('/name="remember"[^>]*checked/i', $html);
        $this->assertCleanMarkup($html);
    }

    public function test_password_recovery_and_confirmation_use_the_approved_split_screen(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Reset password')
            ->assertSee('Secure administrator access')
            ->assertSee('Curated gifts for');

        $admin = User::factory()->administrator()->create();
        $this->actingAs($admin)->get('/user/confirm-password')
            ->assertOk()
            ->assertSee('Confirm password')
            ->assertSee('data-password-toggle', false)
            ->assertSee('Secure administrator access');
    }

    public function test_two_factor_screens_keep_the_existing_security_controls(): void
    {
        $admin = User::factory()->administrator()->create(['email' => 'owner@example.test']);

        $this->post('/login', [
            'email' => 'owner@example.test',
            'password' => 'password',
        ])->assertRedirect('/two-factor-challenge');

        $this->get('/two-factor-challenge')
            ->assertOk()
            ->assertSee('Two-factor check')
            ->assertSee('recovery_code', false)
            ->assertSee('Secure administrator access');

        $pending = User::factory()->administrator()->create();
        $pending->two_factor_secret = null;
        $pending->two_factor_confirmed_at = null;
        $pending->save();

        $this->actingAs($pending)->get(route('admin.two-factor'))
            ->assertOk()
            ->assertSee('Two-factor authentication')
            ->assertSee('Start two-factor setup')
            ->assertSee('Secure administrator access');
    }

    public function test_failed_sign_in_keeps_the_royal_layout_and_hides_account_details(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'missing@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Welcome Back')
            ->assertSee('These credentials do not match our records.')
            ->assertDontSee('missing@example.test is not registered');
    }

    private function assertCleanMarkup(string $html): void
    {
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);
    }
}
