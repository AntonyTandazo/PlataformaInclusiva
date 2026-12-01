<?php

namespace App\Modules\Gamification\Actions;

use App\Modules\Gamification\Models\LeaderboardSnapshot;
use App\Modules\Gamification\Models\UserStat;
use App\Modules\Gamification\Models\XpEvent;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CalculateWeeklyLeaderboardAction
{
    public function execute(?Carbon $weekStart = null): Collection
    {
        $weekStart = $weekStart ? $weekStart->startOfWeek() : Carbon::now()->startOfWeek();
        $weekEnd = $weekStart->copy()->endOfWeek();

        // Get users who opted in to ranking
        $optedInUserIds = UserStat::where('show_in_ranking', true)
            ->pluck('user_id');

        // Calculate XP gained per user during this week from xp_events
        $xpPerUser = XpEvent::whereIn('user_id', $optedInUserIds)
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->selectRaw('user_id, SUM(amount) as weekly_xp')
            ->groupBy('user_id')
            ->orderByDesc('weekly_xp')
            ->get();

        // Clear existing snapshots for this week
        LeaderboardSnapshot::where('week_start', $weekStart->toDateString())->delete();

        $snapshots = collect();
        $rank = 1;

        foreach ($xpPerUser as $entry) {
            $snapshot = LeaderboardSnapshot::create([
                'week_start' => $weekStart->toDateString(),
                'user_id' => $entry->user_id,
                'xp' => (int) $entry->weekly_xp,
                'rank' => $rank++,
            ]);

            $snapshots->push($snapshot);
        }

        return $snapshots;
    }
}
