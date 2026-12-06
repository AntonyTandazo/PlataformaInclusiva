<?php

use App\Modules\Gamification\Http\Controllers\AchievementController;
use App\Modules\Gamification\Http\Controllers\LeaderboardController;
use App\Modules\Gamification\Http\Controllers\PetController;
use App\Modules\Identity\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Identity\Http\Controllers\Auth\EmailVerificationController;
use App\Modules\Identity\Http\Controllers\Auth\NewPasswordController;
use App\Modules\Identity\Http\Controllers\Auth\PasswordResetLinkController;
use App\Modules\Identity\Http\Controllers\Auth\RegisteredUserController;
use App\Modules\Identity\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/registro', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/recuperar-contrasena', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/recuperar-contrasena', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/restablecer-contrasena', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/verificar-correo', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');
    Route::get('/verificar-correo/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/verificar-correo/reenviar', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/mascota', [PetController::class, 'index'])->name('pet.index');
    Route::post('/mascota/alimentar', [PetController::class, 'feed'])->name('pet.feed');
    Route::post('/ranking/preferences', [LeaderboardController::class, 'updatePreferences'])
        ->name('leaderboard.preferences');
});

Route::get('/ranking', [LeaderboardController::class, 'index'])->name('leaderboard.index');
Route::get('/logros', [AchievementController::class, 'index'])->name('achievements.index');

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
