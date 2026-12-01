<?php

use App\Modules\Gamification\Http\Controllers\AchievementController;
use App\Modules\Gamification\Http\Controllers\LeaderboardController;
use App\Modules\Gamification\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ranking', [LeaderboardController::class, 'index'])->name('leaderboard.index');
Route::post('/ranking/preferences', [LeaderboardController::class, 'updatePreferences'])->name('leaderboard.preferences')->middleware('auth');
Route::get('/logros', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/mascota', [PetController::class, 'index'])->name('pet.index')->middleware('auth');
Route::post('/mascota/alimentar', [PetController::class, 'feed'])->name('pet.feed')->middleware('auth');
