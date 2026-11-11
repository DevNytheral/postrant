<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaIds = Categoria::pluck('id');

        Producto::factory()
            ->count(12)
            ->create([
                'id_categoria' => fn () => $categoriaIds->random(),
            ]);
    }
}
