<?php

namespace App\Modules\Gamification\Actions;

use App\Models\User;
use App\Modules\Gamification\Models\UserPet;
use App\Modules\Gamification\Models\UserStat;

class EvolvePetAction
{
    public function execute(User $user): ?UserPet
    {
        $pet = UserPet::with('species')->where('user_id', $user->id)->first();
        if (! $pet || ! $pet->species) {
            return null;
        }

        $stats = UserStat::where('user_id', $user->id)->first();
        $totalXp = $stats ? $stats->total_xp : 0;

        $stages = $pet->species->stages; // array of stages
        $currentStage = $pet->stage;

        $targetStage = $currentStage;
        foreach ($stages as $stageData) {
            if ($totalXp >= ($stageData['xp_required'] ?? 0)) {
                $targetStage = $stageData['stage'];
            }
        }

        if ($targetStage > $currentStage) {
            $pet->stage = $targetStage;
            $pet->save();
        }

        return $pet;
    }
}
