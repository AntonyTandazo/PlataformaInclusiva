<?php

namespace App\Modules\Gamification\Listeners\Concerns;

use App\Modules\Gamification\Events\LessonCompleted;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Fault-tolerance policy shared by every queued Gamification listener.
 *
 * Technique: retry with exponential back-off + dead-letter handling.
 *
 * Gamification runs asynchronously, so a transient failure (database
 * deadlock, lost connection, worker restart) must never lose the reward or
 * break the lesson flow. Laravel reads these members when it dispatches the
 * listener to the queue:
 *
 *  - $tries                   : total attempts (1 first try + 3 retries) before the job is declared failed.
 *  - backoff()                : seconds to wait before each retry (10 s, 1 min, 5 min).
 *  - $deleteWhenMissingModels : if the user was deleted meanwhile, drop the job
 *                               instead of retrying something that can never succeed.
 *  - failed()                 : called once all attempts are exhausted. The job is
 *                               kept in the `failed_jobs` table so it can be replayed
 *                               with `php artisan queue:retry all`.
 */
trait ResilientListener
{
    /** Maximum number of attempts for the queued job. */
    public int $tries = 4;

    /** Do not retry when the serialized User no longer exists. */
    public bool $deleteWhenMissingModels = true;

    /**
     * Seconds to wait between attempts (exponential back-off).
     *
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    /**
     * Last resort after every retry failed: leave a traceable log entry.
     * The reward is not lost, it stays in `failed_jobs` for later replay.
     */
    public function failed(LessonCompleted $event, Throwable $exception): void
    {
        Log::error('Gamification listener failed after all retries', [
            'listener' => static::class,
            'user_id' => $event->user->id,
            'lesson_id' => $event->lessonId,
            'attempts' => $this->tries,
            'exception' => $exception::class,
            'message' => $exception->getMessage(),
        ]);
    }
}
