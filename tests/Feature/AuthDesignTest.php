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

    public function test_official_sign_in_uses_login_design_a(): void
    {
        $html = (string) $this->get('/login')
            ->assertOk()
            ->assertSee('Administrator sign in')
            ->assertSee('Thoughtful gifts, prepared with care.')
            ->assertSee('name="remember"', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee(route('login'), false)
            ->getContent();

        $this->assertCleanMarkup($html);
    }

    public function test_password_recovery_and_confirmation_use_the_approved_split_screen(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Reset password')
            ->assertSee('Thoughtful gifts, prepared with care.');

        $admin = User::factory()->administrator()->create();
        $this->actingAs($admin)->get('/user/confirm-password')
            ->assertOk()
            ->assertSee('Confirm password')
            ->assertSee('data-password-toggle', false)
            ->assertSee('Thoughtful gifts, prepared with care.');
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
            ->assertSee('Thoughtful gifts, prepared with care.');

        $pending = User::factory()->administrator()->create();
        $pending->two_factor_secret = null;
        $pending->two_factor_confirmed_at = null;
        $pending->save();

        $this->actingAs($pending)->get(route('admin.two-factor'))
            ->assertOk()
            ->assertSee('Two-factor authentication')
            ->assertSee('Start two-factor setup')
            ->assertSee('Thoughtful gifts, prepared with care.');
    }

    private function assertCleanMarkup(string $html): void
    {
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);
    }
}
