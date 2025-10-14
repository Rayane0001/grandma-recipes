<?php

namespace App\Providers;

use App\Models\Recette;
use App\Policies\RecettePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Les mappings des policies pour l'application.
     *
     * @var array
     */
    protected $policies = [
        Recette::class => RecettePolicy::class,
    ];

    /**
     * Enregistrer les policies.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
