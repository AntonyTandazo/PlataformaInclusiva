<?php

namespace App\Modules\Identity\Actions;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class SendPasswordResetLinkAction
{
    /**
     * Send a password reset link to the given email address.
     */
    public function execute(string $email): string
    {
        return Password::sendResetLink([
            'email' => Str::lower(trim($email)),
        ]);
    }
}
