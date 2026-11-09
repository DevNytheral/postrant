<?php

namespace App\Providers;

use App\Interfaces\DetallePedidoInterface;
use App\Interfaces\PagoInterface;
use App\Interfaces\PedidoInterface;
use App\Repositories\DetallePedidoRepository;
use App\Repositories\PagoRepository;
use App\Repositories\PedidoRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PedidoInterface::class, PedidoRepository::class);
        $this->app->bind(DetallePedidoInterface::class, DetallePedidoRepository::class);
        $this->app->bind(PagoInterface::class, PagoRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
