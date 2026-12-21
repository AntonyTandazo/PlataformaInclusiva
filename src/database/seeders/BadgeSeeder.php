<?php

namespace Database\Seeders;

use App\Modules\Gamification\Models\Badge;
use App\Modules\Gamification\Models\UserBadge;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
                'key' => 'three_lessons',
                'name' => 'Paso a paso',
                'description' => 'Completa tres lecciones diferentes.',
                'icon' => 'star',
                'criteria' => ['type' => 'lessons_completed', 'count' => 3],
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

        // Recognize learners who passed this milestone before the badge existed.
        $badgeId = Badge::where('key', 'three_lessons')->firstOrFail()->id;
        $students = DB::table('lesson_progress')->select('user_id')
            ->groupBy('user_id')->havingRaw('COUNT(*) >= 3')->pluck('user_id');
        foreach ($students as $userId) {
            UserBadge::firstOrCreate(
                ['badge_id' => $badgeId, 'user_id' => $userId], ['awarded_at' => now()]
            );
        }
    }
}
