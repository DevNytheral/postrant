<?php

namespace App\Providers;

use App\Interfaces\CategoriaInterface;
use App\Interfaces\CompraInterface;
use App\Interfaces\DetalleCompraInterface;
use App\Interfaces\DetallePedidoInterface;
use App\Interfaces\EmpleadoInterface;
use App\Interfaces\InsumoInterface;
use App\Interfaces\MesaInterface;
use App\Interfaces\PagoInterface;
use App\Interfaces\PedidoInterface;
use App\Interfaces\PrediccionIaInterface;
use App\Interfaces\ProductoInsumoInterface;
use App\Interfaces\ProductoInterface;
use App\Interfaces\ProveedorInterface;
use App\Interfaces\RolInterface;
use App\Repositories\CategoriaRepository;
use App\Repositories\CompraRepository;
use App\Repositories\DetalleCompraRepository;
use App\Repositories\DetallePedidoRepository;
use App\Repositories\EmpleadoRepository;
use App\Repositories\InsumoRepository;
use App\Repositories\MesaRepository;
use App\Repositories\PagoRepository;
use App\Repositories\PedidoRepository;
use App\Repositories\PrediccionIaRepository;
use App\Repositories\ProductoInsumoRepository;
use App\Repositories\ProductoRepository;
use App\Repositories\ProveedorRepository;
use App\Repositories\RolRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Entidades de Sergio (Seguridad, Roles, Empleados y Salón/Mesas)
        $this->app->bind(RolInterface::class, RolRepository::class);
        $this->app->bind(EmpleadoInterface::class, EmpleadoRepository::class);
        $this->app->bind(MesaInterface::class, MesaRepository::class);

        // Entidades de Sebastián (Menú, Inventario y Recetas)
        $this->app->bind(CategoriaInterface::class, CategoriaRepository::class);
        $this->app->bind(ProductoInterface::class, ProductoRepository::class);
        $this->app->bind(InsumoInterface::class, InsumoRepository::class);
        $this->app->bind(ProductoInsumoInterface::class, ProductoInsumoRepository::class);

        // Entidades de Camilo (Ventas y Facturación)
        $this->app->bind(PedidoInterface::class, PedidoRepository::class);
        $this->app->bind(DetallePedidoInterface::class, DetallePedidoRepository::class);
        $this->app->bind(PagoInterface::class, PagoRepository::class);

        // Entidades de Jonnathan (Abastecimiento e IA)
        $this->app->bind(ProveedorInterface::class, ProveedorRepository::class);
        $this->app->bind(CompraInterface::class, CompraRepository::class);
        $this->app->bind(DetalleCompraInterface::class, DetalleCompraRepository::class);
        $this->app->bind(PrediccionIaInterface::class, PrediccionIaRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
