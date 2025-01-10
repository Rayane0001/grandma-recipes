<?php

namespace App\Providers;

use App\Models\Recette;
use App\Policies\TachePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Les politiques du modèle.
     */
    protected $policies = [
        Recette::class => TachePolicy::class, // Associe TachePolicy à Recette
    ];

    /**
     * Enregistre les politiques.
     */
    public function boot()
    {
        $this->registerPolicies();
    }
}
