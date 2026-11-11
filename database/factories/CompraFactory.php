<?php

namespace Database\Factories;

use App\Models\Compra;
use App\Models\Proveedor;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Compra>
 */
class CompraFactory extends Factory
{
    protected $model = Compra::class;

    public function definition(): array
    {
        return [
            'numero_factura_proveedor' => $this->faker->unique()->numerify('FAC-PROV-#####'),
            'fecha_compra' => $this->faker->dateTimeThisMonth(),
            'total_compra' => $this->faker->randomFloat(2, 50000, 1500000),
            'id_proveedor' => Proveedor::factory(),
            'id_empleado' => Usuario::factory(),
        ];
    }
}
