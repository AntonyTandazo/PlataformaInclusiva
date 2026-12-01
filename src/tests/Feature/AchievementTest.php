<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Gamification\Actions\EvaluateAndAwardBadgesAction;
use App\Modules\Gamification\Models\Badge;
use App\Modules\Gamification\Models\UserBadge;
use Database\Seeders\BadgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AchievementTest extends TestCase
{
    use RefreshDatabase;

    public function test_evaluate_and_award_badges_action_awards_badge_without_duplicates(): void
    {
        $this->seed(BadgeSeeder::class);
        $user = User::factory()->create();
        $action = new EvaluateAndAwardBadgesAction;

        // Run twice
        $action->execute($user);
        $action->execute($user);

        $badge = Badge::where('key', 'first_lesson')->first();

        $count = UserBadge::where('user_id', $user->id)
            ->where('badge_id', $badge->id)
            ->count();

        // Should be exactly 1 (no duplicates)
        $this->assertEquals(1, $count);
    }

    public function test_achievements_page_loads_successfully(): void
    {
        $response = $this->get('/logros');

        $response->assertStatus(200);
        $response->assertViewIs('gamification.achievements');
    }
}
