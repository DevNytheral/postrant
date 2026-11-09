<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\PrediccionIaInterface;
use App\Repositories\PrediccionIaRepository;

class PrediccionIaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PrediccionIaInterface::class, PrediccionIaRepository::class);
    }

    public function boot(): void
    {
        //
    }
}