<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\CompraInterface;
use App\Repositories\CompraRepository;

class CompraServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CompraInterface::class, CompraRepository::class);
    }

    public function boot(): void
    {
        //
    }
} 