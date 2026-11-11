<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nombre_rol' => 'Administrador',
                'descripcion' => 'Control total del sistema, usuarios, inventario y reportes.',
            ],
            [
                'nombre_rol' => 'Mesero',
                'descripcion' => 'Gestión de mesas, toma de comandas y solicitud de cuentas.',
            ],
            [
                'nombre_rol' => 'Cajero',
                'descripcion' => 'Facturación, liquidación de pagos y arqueo de caja.',
            ],
        ];

        foreach ($roles as $rol) {
            if (! Rol::where('nombre_rol', $rol['nombre_rol'])->exists()) {
                Rol::factory()->create($rol);
            }
        }
    }
}
