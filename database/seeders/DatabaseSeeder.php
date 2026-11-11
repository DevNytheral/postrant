<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            UsuarioSeeder::class,
            MesaSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            InsumoSeeder::class,
            ProductoInsumoSeeder::class,
            ProveedorSeeder::class,
            CompraSeeder::class,
            DetalleCompraSeeder::class,
            PedidoSeeder::class,
            DetallePedidoSeeder::class,
            PagoSeeder::class,
            PrediccionIaSeeder::class,
        ]);
    }
}
