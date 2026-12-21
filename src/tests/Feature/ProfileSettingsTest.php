<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Identity\Models\Profile;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_authenticated_user_sees_default_preferences_when_profile_does_not_exist(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertViewHas('preferences', Profile::DEFAULT_ACCESSIBILITY_PREFERENCES);
        $response->assertSee(__('profile.heading'));
        $response->assertSee(__('profile.fields.high_contrast'));
        $response->assertSee(__('profile.fields.reduce_motion'));
    }

    public function test_profile_examples_and_save_destinations(): void
    {
        $user = User::factory()->create();
        $data = ['accessibility_preferences' => ['font_size' => 'extra_large']];
        $this->actingAs($user)->put(route('profile.update'), $data)->assertRedirect(route('profile.edit'));
        $this->get(route('profile.edit'))->assertOk()
            ->assertSee('data-size="normal"', false)->assertSee('data-size="large"', false)
            ->assertSee('data-size="extra_large" aria-current="true"', false)
            ->assertSee(__('profile.messages.saved'))->assertSee(__('profile.actions.continue'));
        $this->put(route('profile.update'), $data + ['continue_to_courses' => '1'])->assertRedirect(route('home'));
        $this->get(route('home'))->assertOk()->assertSee(__('profile.messages.saved'))->assertSee('font-size:145%', false);
    }

    public function test_profile_form_shows_saved_values(): void
    {
        $user = User::factory()->create();
        $user->profile()->create([
            'display_name' => 'Ana',
            'accessibility_preferences' => [
                'high_contrast' => true,
                'font_size' => 'extra_large',
                'reduce_motion' => true,
            ],
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertSee('value="Ana"', false);
        $response->assertSee('value="extra_large" selected', false);
    }

    public function test_update_creates_profile_when_missing_and_saves_preferences(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'display_name' => 'Ana',
            'accessibility_preferences' => [
                'high_contrast' => true,
                'font_size' => 'large',
                'reduce_motion' => true,
            ],
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status', __('profile.messages.saved'));

        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'display_name' => 'Ana',
        ]);

        $preferences = $user->fresh()->profile->preferences();

        $this->assertTrue($preferences['high_contrast']);
        $this->assertSame('large', $preferences['font_size']);
        $this->assertTrue($preferences['reduce_motion']);
    }

    public function test_partial_update_preserves_unspecified_preferences_and_display_name(): void
    {
        $user = User::factory()->create();
        $user->profile()->create([
            'display_name' => 'Ana',
            'accessibility_preferences' => [
                'high_contrast' => true,
                'font_size' => 'large',
                'reduce_motion' => true,
            ],
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'accessibility_preferences' => [
                'font_size' => 'extra_large',
            ],
        ])->assertRedirect(route('profile.edit'));

        $profile = $user->fresh()->profile;
        $preferences = $profile->preferences();

        $this->assertSame('Ana', $profile->display_name);
        $this->assertTrue($preferences['high_contrast']);
        $this->assertSame('extra_large', $preferences['font_size']);
        $this->assertTrue($preferences['reduce_motion']);
    }

    public function test_empty_display_name_is_stored_as_null(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'display_name' => '   ',
            'accessibility_preferences' => [
                'font_size' => 'normal',
            ],
        ])->assertRedirect(route('profile.edit'));

        $this->assertNull($user->fresh()->profile->display_name);
    }

    public function test_invalid_font_size_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'accessibility_preferences' => [
                'font_size' => 'gigante',
            ],
        ])->assertSessionHasErrors('accessibility_preferences.font_size');

        $this->assertDatabaseCount('profiles', 0);
    }

    public function test_unknown_accessibility_preferences_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'accessibility_preferences' => [
                'unknown_key' => true,
            ],
        ])->assertSessionHasErrors('accessibility_preferences');
    }

    public function test_update_only_changes_the_authenticated_users_profile(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherUser->profile()->create([
            'display_name' => 'Otra persona',
            'accessibility_preferences' => [
                'high_contrast' => false,
                'font_size' => 'normal',
                'reduce_motion' => false,
            ],
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'display_name' => 'Ana',
            'accessibility_preferences' => [
                'high_contrast' => true,
                'font_size' => 'large',
                'reduce_motion' => true,
            ],
        ])->assertRedirect(route('profile.edit'));

        $otherProfile = $otherUser->fresh()->profile;

        $this->assertSame('Otra persona', $otherProfile->display_name);
        $this->assertSame(Profile::DEFAULT_ACCESSIBILITY_PREFERENCES, $otherProfile->preferences());
    }

    public function test_profile_routes_require_authentication(): void
    {
        $editRoute = Route::getRoutes()->getByName('profile.edit');
        $updateRoute = Route::getRoutes()->getByName('profile.update');

        $this->assertNotNull($editRoute);
        $this->assertNotNull($updateRoute);
        $this->assertContains('auth', $editRoute->gatherMiddleware());
        $this->assertContains('auth', $updateRoute->gatherMiddleware());
    }
}
