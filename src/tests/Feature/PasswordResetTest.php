<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
        $response->assertSee(__('auth.forgot.heading'));
        $response->assertSee(route('password.email'), false);
        $response->assertSee(route('login'), false);
    }

    public function test_login_screen_links_to_password_reset(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee(route('password.request'), false);
        $response->assertSee(__('auth.login.forgot_password'));
    }

    public function test_mail_transport_failure_is_explained_on_password_recovery(): void
    {
        $user = User::factory()->create();
        Notification::shouldReceive('send')->once()->andThrow(new TransportException('SMTP unavailable'));
        $this->from(route('password.request'))->post(route('password.email'), [
            'email' => $user->email,
        ])->assertRedirect(route('password.request'))->assertSessionHasErrors(['email' => __('auth.mail_error')]);
    }

    public function test_reset_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'ana@example.com']);

        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'ana@example.com',
        ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status', __('passwords.sent'));

        Notification::assertSentTo($user, ResetPassword::class);

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'ana@example.com',
        ]);
    }

    public function test_reset_link_is_not_sent_for_an_unknown_email(): void
    {
        Notification::fake();

        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'unknown@example.com',
        ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors(['email' => __('passwords.user')]);

        Notification::assertNothingSent();
    }

    public function test_reset_link_requests_are_throttled(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'ana@example.com']);

        $this->post(route('password.email'), [
            'email' => 'ana@example.com',
        ])->assertSessionHas('status', __('passwords.sent'));

        $this->post(route('password.email'), [
            'email' => 'ana@example.com',
        ])->assertSessionHasErrors(['email' => __('passwords.throttled')]);

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'test-token',
            'email' => 'ana@example.com',
        ]));

        $response->assertOk();
        $response->assertSee(__('auth.reset.heading'));
        $response->assertSee('ana@example.com');
        $response->assertSee('value="test-token"', false);
        $response->assertSee(route('password.store'), false);
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'old-password',
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.store'), [
            'token' => $token,
            'email' => 'ana@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', __('passwords.reset'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));

        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'ana@example.com',
        ]);
    }

    public function test_password_cannot_be_reset_with_an_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'old-password',
        ]);

        $response = $this->post(route('password.store'), [
            'token' => 'invalid-token',
            'email' => 'ana@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertSessionHasErrors(['email' => __('passwords.token')]);

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_password_cannot_be_reset_with_an_expired_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'old-password',
        ]);

        $token = Password::broker()->createToken($user);

        $this->travel(61)->minutes();

        $response = $this->post(route('password.store'), [
            'token' => $token,
            'email' => 'ana@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertSessionHasErrors(['email' => __('passwords.token')]);

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_authenticated_users_are_redirected_from_password_reset_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('password.request'))
            ->assertRedirect('/');
    }

    public function test_password_reset_notification_uses_spanish_texts(): void
    {
        $user = User::factory()->create();

        $mail = (new ResetPassword('test-token'))->toMail($user);

        $this->assertSame('Restablece tu contraseña', $mail->subject);
        $this->assertSame('Restablecer contraseña', $mail->actionText);
        $this->assertContains(
            'Recibes este correo porque se solicitó restablecer la contraseña de tu cuenta.',
            $mail->introLines,
        );
        $this->assertContains(
            'Este enlace para restablecer la contraseña caducará en 60 minutos.',
            $mail->outroLines,
        );
        $this->assertContains(
            'Si no solicitaste restablecer la contraseña, no tienes que hacer nada más.',
            $mail->outroLines,
        );
    }
}
