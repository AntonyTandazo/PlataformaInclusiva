<?php

namespace App\Modules\Gamification\Listeners;

use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Models\Badge;
use App\Modules\Gamification\Models\UserBadge;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;

class EvaluateBadgesListener implements ShouldQueue
{
    public function handle(LessonCompleted $event): void
    {
        // Check for 'first_lesson' badge or similar
        $badge = Badge::where('key', 'first_lesson')->first();

        if ($badge) {
            $hasBadge = UserBadge::where('user_id', $event->user->id)
                ->where('badge_id', $badge->id)
                ->exists();

            if (! $hasBadge) {
                UserBadge::create([
                    'user_id' => $event->user->id,
                    'badge_id' => $badge->id,
                    'awarded_at' => Carbon::now(),
                ]);
            }
        }
    }
}
