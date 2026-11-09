<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\DetalleCompraInterface;
use App\Repositories\DetalleCompraRepository;

class DetalleCompraServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DetalleCompraInterface::class, DetalleCompraRepository::class);
    }

    public function boot(): void
    {
        //
    }
}