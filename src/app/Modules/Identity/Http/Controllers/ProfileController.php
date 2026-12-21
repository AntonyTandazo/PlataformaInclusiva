<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\UpdateProfileAction;
use App\Modules\Identity\Http\Requests\UpdateProfileRequest;
use App\Modules\Identity\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->profile ?? new Profile([
            'user_id' => $request->user()->id,
        ]);

        return view('identity.profile.edit', [
            'profile' => $profile,
            'preferences' => $profile->preferences(),
        ]);
    }

    public function update(UpdateProfileRequest $request, UpdateProfileAction $action): RedirectResponse
    {
        $action->execute($request->user(), $request->validated());

        return redirect()
            ->route($request->boolean('continue_to_courses') ? 'home' : 'profile.edit')
            ->with('status', __('profile.messages.saved'));
    }
}
