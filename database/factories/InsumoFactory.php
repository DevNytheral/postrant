<?php

namespace Database\Factories;

use App\Models\Insumo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Insumo>
 */
class InsumoFactory extends Factory
{
    protected $model = Insumo::class;

    public function definition(): array
    {
        return [
            'nombre_insumo' => substr($this->faker->unique()->words(2, true), 0, 120),
            'unidad_medida' => $this->faker->randomElement(['kg', 'g', 'litro', 'ml', 'unidad']),
            'stock_actual' => $this->faker->randomFloat(3, 5, 100),
            'stock_minimo' => $this->faker->randomFloat(3, 1, 10),
            'costo_unitario_promedio' => $this->faker->randomFloat(2, 1000, 35000),
        ];
    }
}
