<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        return [
            'nombre_categoria' => substr($this->faker->unique()->words(2, true), 0, 100),
            'descripcion' => $this->faker->sentence(),
            'activa' => true,
        ];
    }
}
