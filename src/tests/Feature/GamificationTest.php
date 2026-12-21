<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Gamification\Actions\AwardXpAction;
use App\Modules\Gamification\Actions\UpdateStreakAction;
use App\Modules\Gamification\Events\LessonCompleted;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class GamificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_can_unlock_level_five(): void
    {
        $user = User::factory()->create();
        $award = new AwardXpAction;
        $this->assertEquals(1, $award->execute($user, 19, 'lesson', 1)->level);
        $this->assertEquals(2, $award->execute($user, 1, 'lesson', 2)->level);
        $this->assertEquals(5, $award->execute($user, 71, 'lesson', 3)->level);
    }

    public function test_award_xp_action_updates_stats(): void
    {
        $user = User::factory()->create();
        $action = new AwardXpAction;

        $stats = $action->execute($user, 150, 'lesson', 1);

        $this->assertEquals(150, $stats->total_xp);
        $this->assertEquals(8, $stats->level);
        $this->assertDatabaseHas('xp_events', [
            'user_id' => $user->id,
            'amount' => 150,
        ]);
    }

    public function test_update_streak_action_maintains_streak(): void
    {
        $user = User::factory()->create();
        $action = new UpdateStreakAction;

        $stats = $action->execute($user);
        $this->assertEquals(1, $stats->current_streak);
        $this->assertEquals(1, $stats->best_streak);

        // Run again today, streak should remain 1
        $stats2 = $action->execute($user);
        $this->assertEquals(1, $stats2->current_streak);
    }

    public function test_lesson_completed_event_pushes_jobs_to_queue(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        event(new LessonCompleted($user, 1, 50));

        Queue::assertPushed(CallQueuedListener::class);
    }
}
