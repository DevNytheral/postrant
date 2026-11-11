<?php

namespace Database\Factories;

use App\Models\Rol;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rol>
 */
class RolFactory extends Factory
{
    protected $model = Rol::class;

    public function definition(): array
    {
        return [
            'nombre_rol' => substr($this->faker->unique()->words(2, true), 0, 50),
            'descripcion' => $this->faker->sentence(),
        ];
    }
}
