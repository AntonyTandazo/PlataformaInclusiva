<?php

use App\Modules\Gamification\Http\Controllers\AchievementController;
use App\Modules\Gamification\Http\Controllers\LeaderboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ranking', [LeaderboardController::class, 'index'])->name('leaderboard.index');
Route::post('/ranking/preferences', [LeaderboardController::class, 'updatePreferences'])->name('leaderboard.preferences')->middleware('auth');
Route::get('/logros', [AchievementController::class, 'index'])->name('achievements.index');
