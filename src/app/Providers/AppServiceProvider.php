<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Listeners\AwardXpListener;
use App\Modules\Gamification\Listeners\EvaluateBadgesListener;
use App\Modules\Gamification\Listeners\FeedPetListener;
use App\Modules\Gamification\Listeners\UpdateStreakListener;
use App\Modules\Identity\Policies\UserPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::define('manage-content', fn (User $user): bool => $user->canManageContent());

        Event::listen(LessonCompleted::class, AwardXpListener::class);
        Event::listen(LessonCompleted::class, UpdateStreakListener::class);
        Event::listen(LessonCompleted::class, EvaluateBadgesListener::class);
        Event::listen(LessonCompleted::class, FeedPetListener::class);
    }
}
