<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Actions\AwardXpAction;
use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Listeners\Concerns\ResilientListener;
use Illuminate\Contracts\Queue\ShouldQueue;

class AwardXpListener implements ShouldQueue
{
    // Retry policy and failure handling (see the trait for details).
    use ResilientListener;

    public function __construct(protected AwardXpAction $awardXpAction) {}

    public function handle(LessonCompleted $event): void
    {
        $this->awardXpAction->execute(
            $event->user,
            $event->xpReward,
            'lesson',
            $event->lessonId
        );
    }
}
