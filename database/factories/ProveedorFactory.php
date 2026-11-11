<?php

namespace Database\Factories;

use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proveedor>
 */
class ProveedorFactory extends Factory
{
    protected $model = Proveedor::class;

    public function definition(): array
    {
        return [
            'nit' => $this->faker->unique()->numerify('90#######-#'),
            'razon_social' => substr($this->faker->company(), 0, 150),
            'contacto' => substr($this->faker->name(), 0, 100),
            'telefono' => $this->faker->numerify('3#########'),
            'correo' => $this->faker->companyEmail(),
            'direccion' => substr($this->faker->address(), 0, 200),
            'estado' => 'activo',
        ];
    }
}
