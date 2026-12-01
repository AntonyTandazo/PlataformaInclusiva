<?php

namespace App\Providers;

use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Listeners\AwardXpListener;
use App\Modules\Gamification\Listeners\EvaluateBadgesListener;
use App\Modules\Gamification\Listeners\FeedPetListener;
use App\Modules\Gamification\Listeners\UpdateStreakListener;
use Illuminate\Support\Facades\Event;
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
        Event::listen(LessonCompleted::class, AwardXpListener::class);
        Event::listen(LessonCompleted::class, UpdateStreakListener::class);
        Event::listen(LessonCompleted::class, EvaluateBadgesListener::class);
        Event::listen(LessonCompleted::class, FeedPetListener::class);
    }
}
