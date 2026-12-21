<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->rename('Zorro Conecta', 'Lobo Conecta', ['Lobezno dormido', 'Lobezno curioso', 'Joven', 'Adulto']);
    }

    public function down(): void
    {
        $this->rename('Lobo Conecta', 'Zorro Conecta', ['Huevo', 'Cría', 'Joven', 'Adulta']);
    }

    private function rename(string $from, string $to, array $labels): void
    {
        foreach (DB::table('pet_species')->where('name', $from)->get() as $species) {
            $stages = json_decode($species->stages, true, 512, JSON_THROW_ON_ERROR);
            foreach ($stages as $i => $stage) {
                $stages[$i]['name'] = $labels[$stage['stage'] - 1] ?? $stage['name'];
            }
            DB::table('pet_species')->where('id', $species->id)->update(['name' => $to, 'stages' => json_encode($stages, JSON_THROW_ON_ERROR)]);
        }
    }
};
