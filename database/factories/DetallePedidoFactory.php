<?php

namespace Database\Factories;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetallePedido>
 */
class DetallePedidoFactory extends Factory
{
    protected $model = DetallePedido::class;

    public function definition(): array
    {
        $cantidad = $this->faker->numberBetween(1, 5);
        $precio = $this->faker->randomFloat(2, 8000, 50000);

        return [
            'pedido_id' => Pedido::factory(),
            'producto_id' => Producto::factory(),
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
            'subtotal' => round($cantidad * $precio, 2),
            'observaciones' => $this->faker->optional()->sentence(),
            'estado' => $this->faker->randomElement(['solicitado', 'en_preparacion', 'entregado']),
        ];
    }
}
