<?php

namespace App\Modules\Identity\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\SendPasswordResetLinkAction;
use App\Modules\Identity\Http\Requests\PasswordResetLinkRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('identity.auth.forgot-password');
    }

    public function store(PasswordResetLinkRequest $request, SendPasswordResetLinkAction $action): RedirectResponse
    {
        try {
            $status = $action->execute((string) $request->validated('email'));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            throw ValidationException::withMessages(['email' => __('auth.mail_error')]);
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }
}
