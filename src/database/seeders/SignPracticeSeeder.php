<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class SignPracticeSeeder extends Seeder
{
    public function run(bool $createMissing = false): void
    {
        $course = Course::where('slug', 'sign-language')->first();
        if (! $course) {
            return;
        }

        $activities = [
            'A - F' => [
                'legacy' => ['choices' => ['A', 'B', 'C', 'D']],
                'prompt' => 'Al practicar dactilología, representa una letra por vez. ¿En qué orden deletreas BECA?',
                'options' => ['B · C · E · A', 'B · E · C · A', 'E · B · C · A', 'B · E · A · C'],
                'correct' => 1,
                'hint' => 'Compara cada letra con el alfabeto del video. La segunda letra es E y la última es A.',
            ],
            'G - Ñ' => [
                'legacy' => ['choices' => ['E', 'F', 'G', 'Ñ']],
                'prompt' => 'Compara N y Ñ en el alfabeto. Si alguien deletrea N · I · Ñ · O, ¿qué palabra reconoces?',
                'options' => ['Nino', 'Niña', 'Niño', 'Nido'],
                'correct' => 2,
                'hint' => 'Distingue N de Ñ y comprueba la vocal final. Puedes pausar el video para comparar las dos letras.',
            ],
            'Saludos' => [
                'legacy' => ['options' => ['Saludo formal', 'Saludo informal', 'Despedida', 'Agradecimiento']],
                'prompt' => 'Una compañera llega y te saluda en LSEC. Para reconocer el saludo completo, ¿en qué te fijas?',
                'options' => ['La expresión facial y el movimiento de las manos', 'Solo la mano dominante', 'Solo los labios', 'El volumen de la voz'],
                'correct' => 0,
                'hint' => 'El rostro también comunica. Observa cómo acompaña el movimiento de las manos.',
            ],
        ];

        foreach ($course->units()->with('lessons.exercises')->get()->flatMap->lessons as $lesson) {
            $activity = $activities[$lesson->title] ?? null;
            $exercise = $lesson->exercises->firstWhere('position', 1);
            // Only upgrade the original incomplete examples. Keep editor-authored questions intact.
            if (! $activity || (! $exercise && ! $createMissing)) {
                continue;
            }
            if ($exercise && json_decode($exercise->payload, true) !== $activity['legacy']) {
                continue;
            }

            $values = [
                'xp_reward' => 5,
                'type' => 'choice',
                'prompt' => $activity['prompt'],
                'payload' => json_encode(['options' => $activity['options'], 'correct' => $activity['correct']]),
                'hint' => $activity['hint'],
            ];
            if (! $exercise) {
                $lesson->exercises()->firstOrCreate(['position' => 1], $values);

                continue;
            }

            // Compare the stored JSON in the same MySQL statement that replaces it.
            $lesson->exercises()->whereKey($exercise->id)->where('position', 1)
                ->whereRaw('payload = CAST(? AS JSON)', [$exercise->payload])
                ->update($values);
        }
    }
}
