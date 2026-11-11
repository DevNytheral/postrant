<?php

namespace Database\Factories;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Insumo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetalleCompra>
 */
class DetalleCompraFactory extends Factory
{
    protected $model = DetalleCompra::class;

    public function definition(): array
    {
        $cantidad = $this->faker->randomFloat(3, 1, 50);
        $precio = $this->faker->randomFloat(2, 2000, 40000);

        return [
            'id_compra' => Compra::factory(),
            'id_insumo' => Insumo::factory(),
            'cantidad_comprada' => $cantidad,
            'precio_unitario' => $precio,
            'subtotal' => round($cantidad * $precio, 2),
        ];
    }
}
