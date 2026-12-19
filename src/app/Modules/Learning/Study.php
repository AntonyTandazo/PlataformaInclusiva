<?php

namespace App\Modules\Learning;

use App\Models\Lesson;
use App\Models\User;
use App\Modules\Gamification\Events\LessonCompleted;
use Illuminate\Support\Facades\DB;

class Study
{
    public function questions(Lesson $lesson): array
    {
        abort_unless($lesson->unit->course->is_published, 404);
        $questions = [];
        foreach ($lesson->exercises()->orderBy('position')->get() as $exercise) {
            $data = json_decode($exercise->payload, true);
            if (isset($data['matches'])) {
                foreach ($data['matches'] as $letter => $pattern) {
                    $options = array_values($data['matches']);
                    sort($options, SORT_STRING);
                    $questions[] = ['prompt' => $exercise->prompt.' · '.$letter, 'options' => $options, 'key' => array_search($pattern, $options, true), 'hint' => $exercise->hint];
                }
            } elseif (isset($data['correct'],$data['options'][$data['correct']])) {
                $questions[] = ['prompt' => $exercise->prompt, 'options' => $data['options'], 'key' => $data['correct'], 'hint' => $exercise->hint];
            } else {
                return [];
            }
        }

        return $questions;
    }

    public function submit(User $user, Lesson $lesson, array $answers): string
    {
        $questions = $this->questions($lesson);
        abort_if(! $questions, 422);
        $passed = true;
        foreach ($questions as $index => $question) {
            if ((string) ($answers[$index] ?? '') !== (string) $question['key']) {
                $passed = false;
            }
        }

        return DB::transaction(function () use ($user, $lesson, $passed) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $pair = ['user_id' => $user->id, 'lesson_id' => $lesson->id];
            DB::table('exercise_attempts')->insert($pair + ['passed' => $passed, 'created_at' => now()]);
            if (! $passed) {
                return 'retry';
            }
            if (DB::table('lesson_progress')->where($pair)->exists()) {
                return 'review';
            }
            DB::table('lesson_progress')->insert($pair + ['created_at' => now()]);
            LessonCompleted::dispatch($user, $lesson->id, $lesson->xp_reward);

            return 'completed';
        }, 3);
    }
}
