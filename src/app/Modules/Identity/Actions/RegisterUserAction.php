<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegisterUserAction
{
    /**
     * Create a new user and announce the registration.
     *
     * @param  array{name: string, email: string, password: string}  $data
     * @return array{user: User, sent: bool}
     */
    public function execute(array $data): array
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        try {
            event(new Registered($user));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return ['user' => $user, 'sent' => false];
        }

        return ['user' => $user, 'sent' => true];
    }
}
