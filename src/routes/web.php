<?php

use App\Modules\Gamification\Http\Controllers\AchievementController;
use App\Modules\Gamification\Http\Controllers\LeaderboardController;
use App\Modules\Gamification\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

// Authentication routes - must be before auth middleware
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return redirect()->intended('/');
});

Route::post('/logout', function () {
    auth()->logout();
    return redirect()->intended('/');
});

// Other public routes
Route::get('/ranking', [LeaderboardController::class, 'index'])->name('leaderboard.index');
Route::post('/ranking/preferences', [LeaderboardController::class, 'updatePreferences'])->name('leaderboard.preferences')->middleware('auth');
Route::get('/logros', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/mascota', [PetController::class, 'index'])->name('pet.index')->middleware('auth');
Route::post('/mascota/alimentar', [PetController::class, 'feed'])->name('pet.feed')->middleware('auth');

// Public courses routes
Route::get('/courses', function () {
    $courses = App\Models\Course::where('is_published', true)
        ->with(['units.lessons' => function ($query) {
            $query->orderBy('position');
        }])
        ->get('id', 'slug', 'title', 'description', 'language_type', 'level');
    return view('courses.index', ['courses' => $courses]);
})->name('courses.index');

Route::get('/courses/{course}', function (string $course) {
    $course = App\Models\Course::where('slug', $course)->first();
    if (!$course) {
        abort(404);
    }
    $course->load(['units.lessons.lessonContents' => function ($query) {
        $query->orderBy('position');
    }, 'units.lessons.exercises']);
    return view('courses.show', ['course' => $course]);
})->name('courses.show');

// Media assets routes (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/media/upload', [App\Http\Controllers\MediaAssetController::class, 'create'])->name('media.upload');
    Route::post('/media', [App\Http\Controllers\MediaAssetController::class, 'store'])->name('media.store');
});

// Admin routes for course management
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/courses', [App\Http\Controllers\CourseController::class, 'adminIndex'])->name('admin.courses.index');
    Route::get('/courses/create', [App\Http\Controllers\CourseController::class, 'adminCreate'])->name('admin.courses.create');
    Route::post('/courses', [App\Http\Controllers\CourseController::class, 'adminStore'])->name('admin.courses.store');
    Route::get('/courses/{course}/edit', [App\Http\Controllers\CourseController::class, 'adminEdit'])->name('admin.courses.edit');
    Route::put('/courses/{course}', [App\Http\Controllers\CourseController::class, 'adminUpdate'])->name('admin.courses.update');
    Route::delete('/courses/{course}', [App\Http\Controllers\CourseController::class, 'adminDestroy'])->name('admin.courses.destroy');

    Route::get('/courses/{course}/lessons/create', [App\Http\Controllers\CourseController::class, 'adminLessonCreate'])->name('admin.lessons.create');
    Route::post('/courses/{course}/lessons', [App\Http\Controllers\CourseController::class, 'adminLessonStore'])->name('admin.lessons.store');
});