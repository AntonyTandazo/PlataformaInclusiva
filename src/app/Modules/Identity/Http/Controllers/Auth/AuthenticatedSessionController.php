<?php

namespace App\Modules\Identity\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\AuthenticateUserAction;
use App\Modules\Identity\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('identity.auth.login');
    }

    public function store(LoginRequest $request, AuthenticateUserAction $action): RedirectResponse
    {
        $action->execute($request->only('email', 'password'), $request->ip());

        $request->session()->regenerate();

        return redirect()->intended(route('profile.edit'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
