<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_local_inbox_is_only_offered_in_local_environment(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => 'mailpit']);
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->get(route('verification.notice'))->assertDontSee('localhost:8025');
        $this->app['env'] = 'local';
        $this->get(route('verification.notice'))->assertSee('localhost:8025');
        config(['mail.mailers.smtp.host' => 'other']);
        $this->get(route('verification.notice'))->assertDontSee('localhost:8025');
    }

    public function test_smtp_failure_keeps_account_and_allows_resend(): void
    {
        Notification::shouldReceive('send')->twice()->andThrow(new TransportException('SMTP unavailable'));
        $this->post(route('register.store'), [
            'name' => 'Prueba', 'email' => 'registro@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'))->assertSessionHas('mail_failed', true);
        $this->get(route('verification.notice'))->assertSee(__('auth.verification.failed'));
        $this->post(route('verification.send'))->assertSessionHas('mail_failed', true);
        $this->assertAuthenticated();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_verification_notice_can_be_rendered(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('verification.notice'));

        $response->assertOk();
        $response->assertSee(__('auth.verification.heading'));
        $response->assertSee($user->email);
        $response->assertSee(route('verification.send'), false);
        $response->assertSee(route('logout'), false);
    }

    public function test_unverified_users_are_redirected_to_the_verification_notice(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertRedirect(route('verification.notice'));
    }

    public function test_verified_users_can_access_the_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
    }

    public function test_verified_users_are_redirected_away_from_the_verification_notice(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertRedirect(route('profile.edit'));
    }

    public function test_verification_notice_requires_authentication(): void
    {
        $this->get(route('verification.notice'))->assertRedirect(route('login'));
    }

    public function test_email_can_be_verified_with_a_valid_signed_url(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ],
        );

        $response = $this->actingAs($user)->get($url);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status', __('auth.verification.verified'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_email_cannot_be_verified_with_an_invalid_signature(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ],
        );

        $invalidUrl = str_replace('signature=', 'signature=invalid', $url);

        $this->actingAs($user)->get($invalidUrl)->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_email_can_be_resent(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)
            ->from(route('verification.notice'))
            ->post(route('verification.send'));

        $response->assertRedirect(route('verification.notice'));
        $response->assertSessionHas('status', __('auth.verification.sent'));

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_verification_email_is_sent_when_a_user_registers(): void
    {
        Notification::fake();

        $this->post(route('register.store'), [
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'ana@example.com')->firstOrFail();

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_verification_email_uses_spanish_texts(): void
    {
        $user = User::factory()->unverified()->create();

        $mail = (new VerifyEmail)->toMail($user);

        $this->assertSame('Verifica tu correo electrónico', $mail->subject);
        $this->assertSame('Verificar correo electrónico', $mail->actionText);
        $this->assertContains('Haz clic en el botón para verificar tu correo electrónico.', $mail->introLines);
        $this->assertContains('Si no creaste una cuenta, no tienes que hacer nada más.', $mail->outroLines);
    }

    public function test_registration_drops_another_accounts_pending_verification_link(): void
    {
        Notification::fake();
        $other = User::factory()->unverified()->create();
        $link = fn (User $user) => URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id, 'hash' => sha1($user->email),
        ]);
        $stale = $link($other);
        $this->get($stale)->assertRedirect(route('login'))->assertSessionHas('url.intended', $stale);
        $this->post(route('register.store'), [
            'name' => 'Luna', 'email' => 'luna@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));
        $current = User::where('email', 'luna@example.test')->firstOrFail();
        $this->get($link($current))->assertRedirect(route('profile.edit'))->assertSessionMissing('url.intended');
        $this->get(route('profile.edit'))->assertOk();
        $this->get($stale)->assertForbidden();
        $this->assertFalse($other->fresh()->hasVerifiedEmail());
        $this->assertTrue($current->fresh()->hasVerifiedEmail());
    }

    public function test_verifying_a_new_account_preserves_the_selected_lesson(): void
    {
        Notification::fake();
        $this->seed(CourseSeeder::class);
        $lesson = route('study', Lesson::firstOrFail());
        $this->get($lesson)->assertRedirect(route('login'));
        $this->post(route('register.store'), [
            'name' => 'Luna', 'email' => 'lesson@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));
        $user = User::where('email', 'lesson@example.test')->firstOrFail();
        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id, 'hash' => sha1($user->email),
        ]);
        $this->get($url)->assertRedirect($lesson);
        $this->get($lesson)->assertOk();
    }
}
