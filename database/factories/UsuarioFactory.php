<?php

namespace Database\Factories;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'nombres' => $this->faker->firstName(),
            'apellidos' => $this->faker->lastName(),
            'num_identificacion' => $this->faker->unique()->numerify('10########'),
            'telefono' => $this->faker->numerify('3#########'),
            'correo' => $this->faker->unique()->safeEmail(),
            'nombre_usuario' => substr($this->faker->unique()->userName(), 0, 50),
            'password' => static::$password ??= Hash::make('123456'),
            'estado' => 'activo',
            'fecha_ingreso' => $this->faker->date(),
            'id_rol' => Rol::factory(),
        ];
    }
}
