<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Models\Profile;

class UpdateProfileAction
{
    /**
     * Update the user's profile with the validated data.
     *
     * @param  array{display_name?: string|null, accessibility_preferences?: array<string, mixed>}  $data
     */
    public function execute(User $user, array $data): Profile
    {
        $profile = Profile::firstOrCreate(['user_id' => $user->id]);

        $preferences = array_merge(
            $profile->preferences(),
            array_intersect_key(
                $data['accessibility_preferences'] ?? [],
                Profile::DEFAULT_ACCESSIBILITY_PREFERENCES
            )
        );

        $attributes = [
            'accessibility_preferences' => $preferences,
        ];

        if (array_key_exists('display_name', $data)) {
            $displayName = trim((string) ($data['display_name'] ?? ''));
            $attributes['display_name'] = $displayName !== '' ? $displayName : null;
        }

        $profile->update($attributes);

        return $profile->refresh();
    }
}
