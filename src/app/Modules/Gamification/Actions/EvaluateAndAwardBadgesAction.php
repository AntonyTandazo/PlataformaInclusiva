<?php

namespace App\Modules\Gamification\Actions;

use App\Models\User;
use App\Modules\Gamification\Models\Badge;
use App\Modules\Gamification\Models\UserBadge;
use App\Modules\Gamification\Models\UserStat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EvaluateAndAwardBadgesAction
{
    public function execute(User $user): void
    {
        $stats = UserStat::where('user_id', $user->id)->first();

        // 1. First Lesson badge
        $this->checkAndAward($user, 'first_lesson', true);

        $completed = DB::table('lesson_progress')->where('user_id', $user->id)->count();
        $this->checkAndAward($user, 'three_lessons', $completed >= 3);

        // 2. Streak 7 badge
        if ($stats && $stats->current_streak >= 7) {
            $this->checkAndAward($user, 'streak_7', true);
        }

        // 3. Level 5 badge
        if ($stats && $stats->level >= 5) {
            $this->checkAndAward($user, 'level_5', true);
        }
    }

    protected function checkAndAward(User $user, string $badgeKey, bool $condition): void
    {
        if (! $condition) {
            return;
        }

        $badge = Badge::where('key', $badgeKey)->first();

        if (! $badge) {
            return;
        }

        UserBadge::firstOrCreate(
            ['user_id' => $user->id, 'badge_id' => $badge->id],
            ['awarded_at' => Carbon::now()]
        );
    }
}
