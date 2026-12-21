<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Gamification\Actions\CalculateWeeklyLeaderboardAction;
use App\Modules\Gamification\Models\UserStat;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(CalculateWeeklyLeaderboardAction $weekly)
    {
        $weekStart = Carbon::now()->startOfWeek();
        $rankings = $weekly->standings($weekStart);

        $userStat = auth()->check() ? UserStat::where('user_id', auth()->id())->first() : null;

        return view('gamification.leaderboard', compact('rankings', 'userStat', 'weekStart'));
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'show_in_ranking' => 'required|boolean',
            'display_name' => 'nullable|string|max:50',
        ]);

        $userStat = UserStat::firstOrCreate(
            ['user_id' => auth()->id()],
            ['total_xp' => 0, 'level' => 1, 'current_streak' => 0, 'best_streak' => 0, 'coins' => 0]
        );

        $userStat->update([
            'show_in_ranking' => $request->boolean('show_in_ranking'),
            'display_name' => $request->input('display_name'),
        ]);

        return redirect()->route('leaderboard.index')->with('success', 'Preferencias de ranking actualizadas correctamente.');
    }
}
