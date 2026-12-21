<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Gamification\Models\Badge;
use App\Modules\Gamification\Models\UserBadge;
use Illuminate\Support\Facades\DB;

class AchievementController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        $earnedBadgeIds = auth()->check()
            ? UserBadge::where('user_id', auth()->id())->pluck('badge_id')->toArray()
            : [];

        $completed = auth()->check() ? DB::table('lesson_progress')->where('user_id', auth()->id())->count() : 0;

        return view('gamification.achievements', compact('badges', 'earnedBadgeIds', 'completed'));
    }
}
