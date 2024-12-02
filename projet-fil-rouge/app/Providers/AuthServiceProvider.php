<?php

namespace App\Providers;

use App\Models\Recette;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AppServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Enregistrement des Gates
        Gate::define('delete-recette', function ($user, Recette $recette) {
            return $user->id === $recette->user_id; // Autorise la suppression si l'utilisateur est le créateur
        });

        Gate::define('update-recette', function ($user, Recette $recette) {
            return $user->id === $recette->user_id; // Autorise la modification si l'utilisateur est le créateur
        });

        Gate::define('create-recette', function ($user) {
            return true; // Tous les utilisateurs peuvent créer une recette
        });
    }
}

