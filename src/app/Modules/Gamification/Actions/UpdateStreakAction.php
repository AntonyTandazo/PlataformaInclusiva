<?php

namespace App\Modules\Gamification\Actions;

use App\Models\User;
use App\Modules\Gamification\Models\UserStat;
use Carbon\Carbon;

class UpdateStreakAction
{
    public function execute(User $user): UserStat
    {
        $today = Carbon::today();

        $stats = UserStat::firstOrCreate(
            ['user_id' => $user->id],
            [
                'total_xp' => 0,
                'level' => 1,
                'current_streak' => 0,
                'best_streak' => 0,
                'coins' => 0,
            ]
        );

        $lastActivity = $stats->last_activity_date ? Carbon::parse($stats->last_activity_date)->startOfDay() : null;

        if ($lastActivity === null) {
            // First time activity
            $stats->current_streak = 1;
            $stats->last_activity_date = $today;
        } elseif ($lastActivity->equalTo($today)) {
            // Already active today, streak doesn't change
            return $stats;
        } elseif ($lastActivity->equalTo($today->copy()->subDay())) {
            // Active yesterday, increment streak
            $stats->current_streak += 1;
            $stats->last_activity_date = $today;
        } else {
            // Streak broken, reset to 1
            $stats->current_streak = 1;
            $stats->last_activity_date = $today;
        }

        if ($stats->current_streak > $stats->best_streak) {
            $stats->best_streak = $stats->current_streak;
        }

        $stats->save();

        return $stats;
    }
}
