<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre_producto' => substr($this->faker->words(3, true), 0, 150),
            'descripcion' => $this->faker->sentence(),
            'precio' => $this->faker->randomFloat(2, 5000, 80000),
            'disponible' => true,
            'id_categoria' => Categoria::factory(),
        ];
    }
}
