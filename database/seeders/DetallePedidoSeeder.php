<?php

namespace Database\Seeders;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class DetallePedidoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = Producto::all();
        $pedidos = Pedido::doesntHave('detalles')->get();

        foreach ($pedidos as $pedido) {
            $seleccionados = $productos->random(min(3, $productos->count()));
            $subtotalPedido = 0;

            foreach ($seleccionados as $producto) {
                $cantidad = rand(1, 3);
                $subtotalItem = round($cantidad * $producto->precio, 2);

                DetallePedido::factory()->create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotalItem,
                    'estado' => $pedido->estado === 'pagado' ? 'entregado' : 'en_preparacion',
                ]);

                $subtotalPedido += $subtotalItem;
            }

            $pedido->update([
                'subtotal' => round($subtotalPedido, 2),
                'total' => round($subtotalPedido * 1.08, 2),
            ]);
        }
    }
}
