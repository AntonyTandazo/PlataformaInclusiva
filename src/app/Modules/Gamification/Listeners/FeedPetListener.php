<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Models\UserPet;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;

class FeedPetListener implements ShouldQueue
{
    public function handle(LessonCompleted $event): void
    {
        $pet = UserPet::where('user_id', $event->user->id)->first();

        if ($pet) {
            $pet->happiness = min(100, $pet->happiness + 10);
            $pet->last_fed_at = Carbon::now();
            $pet->save();
        }
    }
}
