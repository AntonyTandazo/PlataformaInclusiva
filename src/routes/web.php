<?php

use App\Modules\Gamification\Http\Controllers\AchievementController;
use App\Modules\Gamification\Http\Controllers\LeaderboardController;
use App\Modules\Gamification\Http\Controllers\PetController;
use App\Modules\Identity\Http\Controllers\Auth\RegisteredUserController;
use App\Modules\Identity\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/registro', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/ranking', [LeaderboardController::class, 'index'])->name('leaderboard.index');
Route::post('/ranking/preferences', [LeaderboardController::class, 'updatePreferences'])->name('leaderboard.preferences')->middleware('auth');
Route::get('/logros', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/mascota', [PetController::class, 'index'])->name('pet.index')->middleware('auth');
Route::post('/mascota/alimentar', [PetController::class, 'feed'])->name('pet.feed')->middleware('auth');
