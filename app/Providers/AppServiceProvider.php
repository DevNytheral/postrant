<?php

namespace App\Providers;

use App\Interfaces\CompraInterface;
use App\Interfaces\DetalleCompraInterface;
use App\Interfaces\DetallePedidoInterface;
use App\Interfaces\PagoInterface;
use App\Interfaces\PedidoInterface;
use App\Interfaces\PrediccionIaInterface;
use App\Interfaces\ProveedorInterface;
use App\Repositories\CompraRepository;
use App\Repositories\DetalleCompraRepository;
use App\Repositories\DetallePedidoRepository;
use App\Repositories\PagoRepository;
use App\Repositories\PedidoRepository;
use App\Repositories\PrediccionIaRepository;
use App\Repositories\ProveedorRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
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
