<?php

namespace Database\Seeders;

use App\Models\Insumo;
use App\Models\Producto;
use App\Models\ProductoInsumo;
use Illuminate\Database\Seeder;

class ProductoInsumoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = Producto::all();
        $insumos = Insumo::all();

        foreach ($productos as $producto) {
            $seleccionados = $insumos->random(min(3, $insumos->count()));

            foreach ($seleccionados as $insumo) {
                if (! ProductoInsumo::where('id_producto', $producto->id)->where('id_insumo', $insumo->id)->exists()) {
                    ProductoInsumo::factory()->create([
                        'id_producto' => $producto->id,
                        'id_insumo' => $insumo->id,
                    ]);
                }
            }
        }
    }
}
