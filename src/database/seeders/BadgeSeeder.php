<?php

namespace Database\Seeders;

use App\Modules\Gamification\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'key' => 'first_lesson',
                'name' => 'Primera Lección',
                'description' => 'Completa tu primera lección en la plataforma.',
                'icon' => 'award',
                'criteria' => ['type' => 'lessons_completed', 'count' => 1],
            ],
            [
                'key' => 'streak_7',
                'name' => 'Racha de Fuego',
                'description' => 'Mantén una racha de aprendizaje de 7 días consecutivos.',
                'icon' => 'fire',
                'criteria' => ['type' => 'streak', 'days' => 7],
            ],
            [
                'key' => 'level_5',
                'name' => 'Estudiante Avanzado',
                'description' => 'Alcanza el nivel 5 de experiencia.',
                'icon' => 'star',
                'criteria' => ['type' => 'level', 'level' => 5],
            ],
        ];

        foreach ($badges as $badgeData) {
            Badge::updateOrCreate(
                ['key' => $badgeData['key']],
                $badgeData
            );
        }
    }
}
