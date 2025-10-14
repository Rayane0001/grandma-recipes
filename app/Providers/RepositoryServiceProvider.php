<?php

namespace App\Providers;

use App\Repositories\IRecetteRepository;
use App\Repositories\RecetteRepository;
use App\Repositories\IIngredientRepository;
use App\Repositories\IngredientRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services du dépôt.
     */
    public function register(): void
    {
        $this->app->bind(IRecetteRepository::class, RecetteRepository::class);
        $this->app->bind(IIngredientRepository::class, IngredientRepository::class);
    }

    /**
     * Bootstrap les services.
     */
    public function boot(): void
    {
        //
    }
}
