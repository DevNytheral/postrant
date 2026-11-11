<?php

namespace Database\Seeders;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $mesaIds = Mesa::pluck('id');
        $meseroRolId = Rol::where('nombre_rol', 'Mesero')->value('id');
        $meseroIds = Usuario::where('id_rol', $meseroRolId)->pluck('id');

        // Pedidos ya pagados para el arqueo
        Pedido::factory()
            ->count(8)
            ->create([
                'mesa_id' => fn () => $mesaIds->random(),
                'mesero_id' => fn () => $meseroIds->random(),
                'estado' => 'pagado',
            ]);

        // Pedidos en curso
        Pedido::factory()
            ->count(2)
            ->create([
                'mesa_id' => fn () => $mesaIds->random(),
                'mesero_id' => fn () => $meseroIds->random(),
                'estado' => 'abierto',
            ]);
    }
}
