<?php

namespace Database\Factories;

use App\Models\Insumo;
use App\Models\Producto;
use App\Models\ProductoInsumo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoInsumo>
 */
class ProductoInsumoFactory extends Factory
{
    protected $model = ProductoInsumo::class;

    public function definition(): array
    {
        return [
            'id_producto' => Producto::factory(),
            'id_insumo' => Insumo::factory(),
            'cantidad_requerida' => $this->faker->randomFloat(3, 0.050, 2.500),
        ];
    }
}
