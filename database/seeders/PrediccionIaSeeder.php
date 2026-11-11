<?php

namespace Database\Seeders;

use App\Models\Insumo;
use App\Models\PrediccionIa;
use Illuminate\Database\Seeder;

class PrediccionIaSeeder extends Seeder
{
    public function run(): void
    {
        $insumos = Insumo::inRandomOrder()->limit(5)->get();

        foreach ($insumos as $insumo) {
            PrediccionIa::factory()->create([
                'id_insumo' => $insumo->id,
            ]);
        }
    }
}
