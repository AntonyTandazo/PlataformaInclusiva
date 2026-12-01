<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Actions\UpdateStreakAction;
use App\Modules\Gamification\Events\LessonCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateStreakListener implements ShouldQueue
{
    public function __construct(protected UpdateStreakAction $updateStreakAction) {}

    public function handle(LessonCompleted $event): void
    {
        $this->updateStreakAction->execute($event->user);
    }
}
