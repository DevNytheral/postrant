<?php

namespace Database\Seeders;

use App\Models\Compra;
use App\Models\Proveedor;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class CompraSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = Usuario::where('nombre_usuario', 'admin')->value('id');
        $proveedorIds = Proveedor::pluck('id');

        Compra::factory()
            ->count(5)
            ->create([
                'id_proveedor' => fn () => $proveedorIds->random(),
                'id_empleado' => $adminId,
            ]);
    }
}
