<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\ProveedorInterface;
use App\Repositories\ProveedorRepository;

class ProveedorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProveedorInterface::class, ProveedorRepository::class);
    }

    public function boot(): void
    {
        //
    }
}