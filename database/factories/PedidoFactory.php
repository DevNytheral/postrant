<?php

namespace Database\Factories;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    protected $model = Pedido::class;

    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 20000, 200000);

        return [
            'codigo' => $this->faker->unique()->numerify('PED-######'),
            'mesa_id' => Mesa::factory(),
            'mesero_id' => Usuario::factory(),
            'estado' => $this->faker->randomElement(['abierto', 'en_cuenta', 'pagado']),
            'subtotal' => $subtotal,
            'total' => round($subtotal * 1.08, 2),
        ];
    }
}
