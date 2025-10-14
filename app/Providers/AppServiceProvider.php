<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\IRecetteRepository;
use App\Repositories\RecetteRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Lie l'interface à l'implémentation
        $this->app->bind(IRecetteRepository::class, RecetteRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
