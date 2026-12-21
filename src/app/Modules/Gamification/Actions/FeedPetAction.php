<?php

namespace App\Modules\Gamification\Actions;

use App\Models\User;
use App\Modules\Gamification\Models\PetSpecies;
use App\Modules\Gamification\Models\UserPet;
use Carbon\Carbon;

class FeedPetAction
{
    public function __construct(protected EvolvePetAction $evolvePetAction) {}

    public function execute(User $user): ?UserPet
    {
        $pet = UserPet::where('user_id', $user->id)->first();

        if (! $pet) {
            // Create default pet if none exists
            $species = PetSpecies::first();
            if (! $species) {
                return null;
            }

            $pet = UserPet::create([
                'user_id' => $user->id,
                'pet_species_id' => $species->id,
                'name' => 'Conectín',
                'stage' => 1,
                'happiness' => 50,
            ]);
        }

        $pet->happiness = min(100, $pet->happiness + 15);
        $pet->last_fed_at = Carbon::now();
        $pet->save();

        // Also check evolution
        $this->evolvePetAction->execute($user);

        return $pet->fresh();
    }
}
