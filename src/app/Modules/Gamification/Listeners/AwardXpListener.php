<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Actions\AwardXpAction;
use App\Modules\Gamification\Events\LessonCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;

class AwardXpListener implements ShouldQueue
{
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
