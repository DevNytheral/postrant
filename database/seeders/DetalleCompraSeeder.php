<?php

namespace Database\Seeders;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Insumo;
use Illuminate\Database\Seeder;

class DetalleCompraSeeder extends Seeder
{
    public function run(): void
    {
        $insumos = Insumo::all();
        $compras = Compra::doesntHave('detalles')->get();

        foreach ($compras as $compra) {
            $seleccionados = $insumos->random(min(3, $insumos->count()));
            $totalCompra = 0;

            foreach ($seleccionados as $insumo) {
                $detalle = DetalleCompra::factory()->create([
                    'id_compra' => $compra->id,
                    'id_insumo' => $insumo->id,
                ]);
                $totalCompra += $detalle->subtotal;
            }

            $compra->update(['total_compra' => round($totalCompra, 2)]);
        }
    }
}
