<?php

namespace App\Modules\Gamification\Actions;

use App\Modules\Gamification\Models\LeaderboardSnapshot;
use App\Modules\Gamification\Models\XpEvent;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CalculateWeeklyLeaderboardAction
{
    public function standings(Carbon $weekStart): Collection
    {
        return XpEvent::query()
            ->join('user_stats', 'user_stats.user_id', '=', 'xp_events.user_id')
            ->where('user_stats.show_in_ranking', true)
            ->whereBetween('xp_events.created_at', [$weekStart, $weekStart->copy()->endOfWeek()])
            ->selectRaw('xp_events.user_id, user_stats.display_name, SUM(xp_events.amount) as weekly_xp')
            ->groupBy('xp_events.user_id', 'user_stats.display_name')
            ->orderByDesc('weekly_xp')->orderBy('xp_events.user_id')->get();
    }

    public function execute(?Carbon $weekStart = null): Collection
    {
        $weekStart = $weekStart ? $weekStart->startOfWeek() : Carbon::now()->startOfWeek();
        $xpPerUser = $this->standings($weekStart);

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
