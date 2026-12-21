<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Actions\EvaluateAndAwardBadgesAction;
use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Listeners\Concerns\ResilientListener;
use Illuminate\Contracts\Queue\ShouldQueue;

class EvaluateBadgesListener implements ShouldQueue
{
    // Retry policy and failure handling (see the trait for details).
    use ResilientListener;

    public function __construct(protected EvaluateAndAwardBadgesAction $evaluateAndAwardBadgesAction) {}

    public function handle(LessonCompleted $event): void
    {
        $this->evaluateAndAwardBadgesAction->execute($event->user);
    }
}
