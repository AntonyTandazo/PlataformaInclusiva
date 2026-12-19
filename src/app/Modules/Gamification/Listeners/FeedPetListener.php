<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Actions\FeedPetAction;
use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Listeners\Concerns\ResilientListener;
use Illuminate\Contracts\Queue\ShouldQueue;

class FeedPetListener implements ShouldQueue
{
    // Retry policy and failure handling (see the trait for details).
    use ResilientListener;

    public function __construct(protected FeedPetAction $feedPetAction) {}

    public function handle(LessonCompleted $event): void
    {
        $this->feedPetAction->execute($event->user);
    }
}
