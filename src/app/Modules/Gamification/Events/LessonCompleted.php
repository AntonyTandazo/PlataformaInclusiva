<?php

namespace App\Modules\Gamification\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LessonCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $user,
        public int $lessonId,
        public int $xpReward = 10
    ) {}
}
