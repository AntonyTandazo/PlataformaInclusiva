<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\MediaAssetController;
use App\Models\Course;
use App\Models\Lesson;
use App\Modules\Gamification\Http\Controllers\AchievementController;
use App\Modules\Gamification\Http\Controllers\LeaderboardController;
use App\Modules\Gamification\Http\Controllers\PetController;
use App\Modules\Identity\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Identity\Http\Controllers\Auth\EmailVerificationController;
use App\Modules\Identity\Http\Controllers\Auth\NewPasswordController;
use App\Modules\Identity\Http\Controllers\Auth\PasswordResetLinkController;
use App\Modules\Identity\Http\Controllers\Auth\RegisteredUserController;
use App\Modules\Identity\Http\Controllers\ProfileController;
use App\Modules\Learning\PracticeController;
use App\Modules\Learning\Study;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $courses = Course::where('is_published', true)->with('units.lessons')->get();
    $done = auth()->check() ? DB::table('lesson_progress')->where('user_id', auth()->id())->pluck('lesson_id') : collect();

    return view('welcome', compact('courses', 'done'));
})->name('home');
Route::redirect('/dashboard', '/');
Route::get('/lecciones/{lesson}', function (Lesson $lesson, Study $study) {
    $questions = $study->questions($lesson);

    $progress = $study->progress(auth()->user(), $lesson);

    return view('study', compact('lesson', 'questions', 'progress'));
})->middleware(['auth', 'verified'])->name('study');
Route::get('/lecciones/{lesson}/xp', function (Request $request, Lesson $lesson, Study $study) {
    abort_unless($lesson->unit->course->is_published, 404);

    return response()->json(['award' => $study->award($request->user(), $lesson)])->header('Cache-Control', 'private, no-store');
})->middleware(['auth', 'verified', 'throttle:60,1'])->name('study.xp');
Route::post('/lecciones/{lesson}', function (Request $request, Lesson $lesson, Study $study) {
    $data = $request->validate(['answers' => 'required|array', 'answers.*' => 'required|integer|min:0']);
    $result = $study->submit($request->user(), $lesson, $data['answers']);

    return redirect()->route('study', $lesson)->with('result', $result)->with('result_lesson', $lesson->id)->withInput();
})->middleware(['auth', 'verified', 'throttle:30,1']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/registro', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1')->name('register.store');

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
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

// Media assets routes (authenticated)
Route::middleware(['auth', 'verified', 'can:manage-content'])->group(function () {
    Route::get('/media/upload', [MediaAssetController::class, 'create'])->name('media.upload');
    Route::post('/media', [MediaAssetController::class, 'store'])->name('media.store');
});

// Admin routes for course management
Route::middleware(['auth', 'verified', 'can:manage-content'])->prefix('admin')->group(function () {
    Route::get('/courses', [CourseController::class, 'adminIndex'])->name('admin.courses.index');
    Route::get('/courses/create', [CourseController::class, 'adminCreate'])->name('admin.courses.create');
    Route::post('/courses', [CourseController::class, 'adminStore'])->name('admin.courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'adminEdit'])->name('admin.courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'adminUpdate'])->name('admin.courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'adminDestroy'])->can('delete', 'course')->name('admin.courses.destroy');

    Route::get('/courses/{course}/lessons/create', [CourseController::class, 'adminLessonCreate'])->name('admin.lessons.create');
    Route::post('/courses/{course}/lessons', [CourseController::class, 'adminLessonStore'])->name('admin.lessons.store');
});

Route::middleware(['auth', 'verified', 'can:manage-content'])->group(function () {
    Route::get('/admin/practicas/{lesson}', [PracticeController::class, 'edit'])->name('practice');
    Route::put('/admin/practicas/{lesson}/video', [PracticeController::class, 'support'])->name('practice.video');
    Route::post('/admin/practicas/{lesson}', [PracticeController::class, 'save']);
});
Route::get('/videos/{block}', [PracticeController::class, 'video'])->name('video');
