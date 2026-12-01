<?php

namespace Database\Seeders;

use App\Modules\Gamification\Models\PetSpecies;
use Illuminate\Database\Seeder;

class PetSpeciesSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['stage' => 1, 'name' => 'Huevo', 'xp_required' => 0],
            ['stage' => 2, 'name' => 'Cría', 'xp_required' => 50],
            ['stage' => 3, 'name' => 'Joven', 'xp_required' => 150],
            ['stage' => 4, 'name' => 'Adulta', 'xp_required' => 300],
        ];

        PetSpecies::updateOrCreate(
            ['name' => 'Zorro Conecta'],
            ['stages' => $stages]
        );
    }
}
