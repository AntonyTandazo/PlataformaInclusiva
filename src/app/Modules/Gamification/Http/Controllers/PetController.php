<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Gamification\Actions\FeedPetAction;
use App\Modules\Gamification\Models\PetSpecies;
use App\Modules\Gamification\Models\UserPet;
use App\Modules\Gamification\Models\UserStat;

class PetController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pet = UserPet::with('species')->where('user_id', $user->id)->first();

        if (! $pet) {
            $species = PetSpecies::first();
            if ($species) {
                $pet = UserPet::create([
                    'user_id' => $user->id,
                    'pet_species_id' => $species->id,
                    'name' => 'Conectín',
                    'stage' => 1,
                    'happiness' => 50,
                ]);
                $pet->load('species');
            }
        }

        $userStat = UserStat::where('user_id', $user->id)->first();

        return view('gamification.pet', compact('pet', 'userStat'));
    }

    public function feed(FeedPetAction $feedPetAction)
    {
        $feedPetAction->execute(auth()->user());

        return redirect()->route('pet.index')->with('success', '¡Has alimentado a tu mascota con éxito!');
    }
}
