<?php

namespace Database\Factories;

use App\Models\Insumo;
use App\Models\PrediccionIa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrediccionIa>
 */
class PrediccionIaFactory extends Factory
{
    protected $model = PrediccionIa::class;

    public function definition(): array
    {
        $consumo = $this->faker->randomFloat(3, 2, 50);

        return [
            'id_insumo' => Insumo::factory(),
            'fecha_generacion' => $this->faker->dateTimeBetween('-7 days', 'now'),
            'horizonte_dias' => $this->faker->randomElement([7, 15, 30]),
            'consumo_estimado' => $consumo,
            'stock_recomendado' => round($consumo * 1.25, 3),
            'nivel_riesgo' => $this->faker->randomElement(['bajo', 'medio', 'critico']),
            'estado' => $this->faker->randomElement(['pendiente', 'aplicada', 'descartada']),
            'observacion' => $this->faker->optional()->sentence(),
        ];
    }
}
