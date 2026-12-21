<?php

namespace Tests\Integration;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

// Run explicitly in the local Compose stack. No external SMTP or real account.
class MailpitTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_verification_through_mailpit(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp' => [
            'transport' => 'smtp', 'host' => 'mailpit', 'port' => 1025, 'timeout' => 5,
        ]]);
        $email = 'conecta-test-'.Str::uuid().'@example.test';
        $this->post(route('register.store'), [
            'name' => 'Prueba de entrega', 'email' => $email,
            'password' => 'testing1234', 'password_confirmation' => 'testing1234',
        ])->assertRedirect(route('verification.notice'))->assertSessionMissing('mail_failed');
        $api = 'http://mailpit:8025/api/v1';
        $message = retry(8, function () use ($api, $email) {
            $list = Http::timeout(4)->get($api.'/search', ['query' => 'to:'.$email])->throw()->json('messages');

            return collect($list)->firstOrFail(fn ($row) => data_get($row, 'To.0.Address') === $email);
        }, 250);
        $endpoint = $api.'/message/'.rawurlencode($message['ID']);
        try {
            $body = Http::get($endpoint)->throw()->json('Text');
            $this->assertSame(1, preg_match('~https?://[^\s<>()]+/verificar-correo/[^\s<>()]+~', $body, $match));
            $this->assertSame(parse_url(config('app.url'), PHP_URL_HOST), parse_url($match[0], PHP_URL_HOST));
            $this->get($match[0])->assertRedirect(route('profile.edit'));
            $this->assertTrue(User::where('email', $email)->firstOrFail()->hasVerifiedEmail());
            $this->get(route('profile.edit'))->assertOk();
        } finally {
            $this->assertNotEmpty($message['ID']);
            Http::delete($api.'/messages', ['IDs' => [$message['ID']]])->throw();
        }
    }
}
