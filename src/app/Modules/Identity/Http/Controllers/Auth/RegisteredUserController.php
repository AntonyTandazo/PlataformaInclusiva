<?php

namespace App\Modules\Identity\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\RegisterUserAction;
use App\Modules\Identity\Http\Requests\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('identity.auth.register');
    }

    public function store(RegisterRequest $request, RegisterUserAction $action): RedirectResponse
    {
        ['user' => $user, 'sent' => $sent] = $action->execute($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        // A link visited before this account existed belongs to another registration.
        $destination = $request->session()->get('url.intended');
        if (is_string($destination) && str_starts_with($destination, route('verification.notice').'/')) {
            $request->session()->forget('url.intended');
        }

        if (! $sent) {
            return redirect()->route('verification.notice')->with('mail_failed', true);
        }

        return redirect()
            ->route('verification.notice')
            ->with('status', __('auth.register.success'));
    }
}
