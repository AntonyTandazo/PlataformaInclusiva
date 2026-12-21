<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Identity\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_relations_are_bidirectional(): void
    {
        $user = User::factory()->create();
        $profile = Profile::create([
            'user_id' => $user->id,
            'display_name' => 'Ana',
        ]);

        $this->assertTrue($user->profile->is($profile));
        $this->assertTrue($profile->user->is($user));
        $this->assertSame('Ana', $user->profile->display_name);
    }

    public function test_accessibility_preferences_are_cast_to_array(): void
    {
        $user = User::factory()->create();

        $profile = Profile::create([
            'user_id' => $user->id,
            'display_name' => 'Ana',
            'accessibility_preferences' => [
                'high_contrast' => true,
                'font_size' => 'large',
                'reduce_motion' => false,
            ],
        ]);

        $preferences = $profile->fresh()->accessibility_preferences;

        $this->assertIsArray($preferences);
        $this->assertTrue($preferences['high_contrast']);
        $this->assertSame('large', $preferences['font_size']);
        $this->assertFalse($preferences['reduce_motion']);
    }

    public function test_deleting_a_user_deletes_their_profile(): void
    {
        $user = User::factory()->create();
        $profile = Profile::create([
            'user_id' => $user->id,
            'display_name' => 'Ana',
        ]);

        $user->delete();

        $this->assertModelMissing($profile);
        $this->assertDatabaseMissing('profiles', ['id' => $profile->id]);
    }
}
