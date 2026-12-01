<?php

namespace App\Modules\Gamification\Actions;

use App\Models\User;
use App\Modules\Gamification\Models\UserStat;
use App\Modules\Gamification\Models\XpEvent;

class AwardXpAction
{
    public function execute(User $user, int $amount, string $sourceType, int $sourceId): UserStat
    {
        // Record XP event
        XpEvent::create([
            'user_id' => $user->id,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'amount' => $amount,
        ]);

        // Update user stats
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

        $stats->total_xp += $amount;
        $stats->coins += (int) ($amount / 5); // 1 coin per 5 XP
        // Simple level formula: every 100 XP is a level
        $stats->level = max(1, (int) floor($stats->total_xp / 100) + 1);
        $stats->save();

        return $stats;
    }
}
