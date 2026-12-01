<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Gamification\Actions\CalculateWeeklyLeaderboardAction;
use App\Modules\Gamification\Models\UserStat;
use App\Modules\Gamification\Models\XpEvent;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaderboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculate_weekly_leaderboard_action_generates_snapshots_and_filters_opt_outs(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        UserStat::create([
            'user_id' => $user1->id,
            'show_in_ranking' => true,
            'display_name' => 'Ana',
        ]);

        UserStat::create([
            'user_id' => $user2->id,
            'show_in_ranking' => false, // Opted out
            'display_name' => 'Bob',
        ]);

        // Add XP events for this week
        XpEvent::create([
            'user_id' => $user1->id,
            'source_type' => 'lesson',
            'source_id' => 1,
            'amount' => 100,
        ]);

        XpEvent::create([
            'user_id' => $user2->id,
            'source_type' => 'lesson',
            'source_id' => 2,
            'amount' => 200,
        ]);

        $action = new CalculateWeeklyLeaderboardAction;
        $snapshots = $action->execute(Carbon::now());

        // Only user1 should be in snapshot because user2 opted out
        $this->assertCount(1, $snapshots);
        $this->assertEquals($user1->id, $snapshots->first()->user_id);
        $this->assertEquals(100, $snapshots->first()->xp);
    }

    public function test_leaderboard_page_loads_successfully(): void
    {
        $response = $this->get('/ranking');

        $response->assertStatus(200);
        $response->assertViewIs('gamification.leaderboard');
    }
}
