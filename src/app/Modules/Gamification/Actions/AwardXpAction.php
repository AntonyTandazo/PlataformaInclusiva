<?php

namespace App\Modules\Gamification\Actions;

use App\Models\User;
use App\Modules\Gamification\Models\UserStat;
use App\Modules\Gamification\Models\XpEvent;
use Illuminate\Support\Facades\DB;

class AwardXpAction
{
    /**
     * Award XP to a user for a given source (for example a lesson).
     *
     * Fault tolerance:
     *  - Atomic: the XP event and the stats update happen in one transaction,
     *    so a failure in the middle can never leave them inconsistent.
     *  - Idempotent: the same user/source pair is rewarded only once, so a
     *    queue retry (or a duplicated event) cannot grant XP twice.
     *  - Serialized: the user's stats row is locked while it is updated, so two
     *    workers processing the same user cannot overwrite each other.
     */
    public function execute(User $user, int $amount, string $sourceType, int $sourceId): UserStat
    {
        return DB::transaction(function () use ($user, $amount, $sourceType, $sourceId): UserStat {
            // Make sure the stats row exists, then lock it for this transaction.
            UserStat::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'total_xp' => 0,
                    'level' => 1,
                    'current_streak' => 0,
                    'best_streak' => 0,
                    'coins' => 0,
                ]
            );

            $stats = UserStat::where('user_id', $user->id)->lockForUpdate()->firstOrFail();

            // Idempotency: this source was already rewarded, nothing to do.
            $alreadyAwarded = XpEvent::where('user_id', $user->id)
                ->where('source_type', $sourceType)
                ->where('source_id', $sourceId)
                ->exists();

            if ($alreadyAwarded) {
                return $stats;
            }

            // Record the XP event (history also used by the weekly ranking).
            XpEvent::create([
                'user_id' => $user->id,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'amount' => $amount,
            ]);

            $stats->total_xp += $amount;
            $stats->coins += (int) ($amount / 5); // 1 coin per 5 XP
            // Four level gains fit within the nine introductory lessons.
            $stats->level = max(1, (int) floor($stats->total_xp / 20) + 1);
            $stats->save();

            return $stats;
        });
    }
}
