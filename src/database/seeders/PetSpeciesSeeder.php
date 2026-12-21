<?php

namespace Database\Seeders;

use App\Modules\Gamification\Models\PetSpecies;
use Illuminate\Database\Seeder;

class PetSpeciesSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['stage' => 1, 'name' => 'Lobezno dormido', 'xp_required' => 0],
            ['stage' => 2, 'name' => 'Lobezno curioso', 'xp_required' => 50],
            ['stage' => 3, 'name' => 'Joven', 'xp_required' => 70],
            ['stage' => 4, 'name' => 'Adulto', 'xp_required' => 91],
        ];

        PetSpecies::updateOrCreate(
            ['name' => 'Lobo Conecta'],
            ['stages' => $stages]
        );
    }
}
