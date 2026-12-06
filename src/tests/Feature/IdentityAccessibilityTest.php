<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdentityAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_error_summary_translation_exists(): void
    {
        $this->assertSame('Revisa los campos marcados:', __('auth.error_summary'));
    }

    public function test_login_errors_are_associated_and_summary_is_announced_once(): void
    {
        $response = $this->from(route('login'))
            ->followingRedirects()
            ->post(route('login.store'), [
                'email' => '',
                'password' => '',
            ]);

        $response->assertOk();
        $response->assertSee('id="error-summary"', false);
        $response->assertSee('tabindex="-1"', false);
        $response->assertSee('aria-describedby="email-error"', false);
        $response->assertSee('aria-describedby="password-error"', false);
        $response->assertSee('id="email-error"', false);
        $response->assertSee('id="password-error"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'role="alert"'));
    }

    public function test_register_errors_are_associated_with_fields(): void
    {
        $response = $this->from(route('register'))
            ->followingRedirects()
            ->post(route('register.store'), [
                'name' => '',
                'email' => '',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertSee('aria-describedby="name-help name-error"', false);
        $response->assertSee('aria-describedby="email-help email-error"', false);
        $response->assertSee('aria-describedby="password-help password-error"', false);
        $response->assertSee('id="name-error"', false);
        $response->assertSee('id="email-error"', false);
        $response->assertSee('id="password-error"', false);
    }

    public function test_password_recovery_email_error_is_associated(): void
    {
        $response = $this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.email'), [
                'email' => '',
            ]);

        $response->assertSee('aria-describedby="email-help email-error"', false);
        $response->assertSee('id="email-error"', false);
    }

    public function test_password_reset_errors_are_associated_with_fields(): void
    {
        $response = $this->from(route('password.reset', [
            'token' => 'fake-token',
            'email' => 'user@example.com',
        ]))
            ->followingRedirects()
            ->post(route('password.store'), [
                'token' => 'fake-token',
                'email' => 'no-es-un-correo',
                'password' => 'short',
                'password_confirmation' => 'short',
            ]);

        $response->assertSee('aria-describedby="email-error"', false);
        $response->assertSee('aria-describedby="password-help password-error"', false);
        $response->assertSee('id="email-error"', false);
        $response->assertSee('id="password-error"', false);
    }

    public function test_profile_errors_are_associated_with_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('profile.edit'))
            ->followingRedirects()
            ->put(route('profile.update'), [
                'display_name' => str_repeat('a', 51),
                'accessibility_preferences' => [
                    'font_size' => 'gigante',
                ],
            ]);

        $response->assertSee('aria-describedby="display_name-help display_name-error"', false);
        $response->assertSee('id="display_name-error"', false);
        $response->assertSee('aria-describedby="font_size-help font_size-error"', false);
        $response->assertSee('id="font_size-error"', false);
    }

    public function test_profile_skip_link_is_translated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertSee('Saltar al contenido principal');
    }
}
