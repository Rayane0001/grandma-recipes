<?php

namespace App\Providers;

use App\Models\Recette;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Enregistrement des Gates
        Gate::define('delete-recette', function ($user, Recette $recette) {
            return $user->id === $recette->user_id || $user->role === 'admin'; // Admin ou créateur
        });

        Gate::define('update-recette', function ($user, Recette $recette) {
            return $user->id === $recette->user_id || $user->role === 'admin'; // Admin ou créateur
        });

        Gate::define('create-recette', function ($user) {
            return $user->role !== 'visiteur'; // Tous sauf les visiteurs
        });
    }
}
