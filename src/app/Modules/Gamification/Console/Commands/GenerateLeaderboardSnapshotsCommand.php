<?php

namespace App\Modules\Gamification\Console\Commands;

use App\Modules\Gamification\Actions\CalculateWeeklyLeaderboardAction;
use Illuminate\Console\Command;

class GenerateLeaderboardSnapshotsCommand extends Command
{
    protected $signature = 'gamification:generate-leaderboard';

    protected $description = 'Generate weekly leaderboard snapshots for the ranking system';

    public function handle(CalculateWeeklyLeaderboardAction $action): int
    {
        $snapshots = $action->execute();

        $this->info('Leaderboard snapshots generated successfully. Total ranked users: '.$snapshots->count());

        return self::SUCCESS;
    }
}
