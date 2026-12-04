<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use Illuminate\Auth\Events\Registered;

class RegisterUserAction
{
    /**
     * Create a new user and announce the registration.
     *
     * @param  array{name: string, email: string, password: string}  $data
     */
    public function execute(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        event(new Registered($user));

        return $user;
    }
}
