<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Gamification\Models\Badge;
use App\Modules\Gamification\Models\UserBadge;

class AchievementController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        $earnedBadgeIds = auth()->check()
            ? UserBadge::where('user_id', auth()->id())->pluck('badge_id')->toArray()
            : [];

        return view('gamification.achievements', compact('badges', 'earnedBadgeIds'));
    }
}
