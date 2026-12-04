<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ResetUserPasswordAction
{
    /**
     * Reset the user's password using a valid broker token.
     *
     * @param  array{email: string, password: string, token: string}  $credentials
     */
    public function execute(array $credentials): string
    {
        $credentials['email'] = Str::lower(trim($credentials['email']));

        return Password::reset($credentials, function (User $user, string $password): void {
            $user->forceFill([
                'password' => $password,
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        });
    }
}
