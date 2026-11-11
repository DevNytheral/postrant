<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categoriasBase = ['Entradas', 'Platos Fuertes', 'Bebidas', 'Postres'];

        foreach ($categoriasBase as $nombre) {
            if (! Categoria::where('nombre_categoria', $nombre)->exists()) {
                Categoria::factory()->create(['nombre_categoria' => $nombre]);
            }
        }

        Categoria::factory()->count(2)->create();
    }
}
