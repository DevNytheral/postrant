<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $adminRolId = Rol::where('nombre_rol', 'Administrador')->value('id');
        $meseroRolId = Rol::where('nombre_rol', 'Mesero')->value('id');
        $cajeroRolId = Rol::where('nombre_rol', 'Cajero')->value('id');

        $fijos = [
            [
                'nombres' => 'Camilo',
                'apellidos' => 'Aricapa',
                'correo' => 'admin@postrant.com',
                'nombre_usuario' => 'admin',
                'id_rol' => $adminRolId,
            ],
            [
                'nombres' => 'Juan',
                'apellidos' => 'Pérez',
                'correo' => 'juan.mesero@postrant.com',
                'nombre_usuario' => 'mesero1',
                'id_rol' => $meseroRolId,
            ],
            [
                'nombres' => 'Carlos',
                'apellidos' => 'López',
                'correo' => 'carlos.cajero@postrant.com',
                'nombre_usuario' => 'cajero1',
                'id_rol' => $cajeroRolId,
            ],
        ];

        foreach ($fijos as $usuario) {
            if (! Usuario::where('nombre_usuario', $usuario['nombre_usuario'])->exists()) {
                Usuario::factory()->create($usuario);
            }
        }

        // Meseros y cajeros adicionales generados con Factory
        Usuario::factory()->count(3)->create(['id_rol' => $meseroRolId]);
        Usuario::factory()->count(2)->create(['id_rol' => $cajeroRolId]);
    }
}
