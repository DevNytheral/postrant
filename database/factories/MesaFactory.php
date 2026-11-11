<?php

namespace Database\Factories;

use App\Models\Mesa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mesa>
 */
class MesaFactory extends Factory
{
    protected $model = Mesa::class;

    public function definition(): array
    {
        return [
            'numero_mesa' => $this->faker->unique()->numerify('M-###'),
            'capacidad' => $this->faker->randomElement([2, 4, 6, 8]),
            'ubicacion' => $this->faker->randomElement(['Salón Principal', 'Terraza', 'Salón VIP']),
            'estado' => $this->faker->randomElement(['disponible', 'ocupada', 'reservada', 'en_cuenta']),
        ];
    }
}
