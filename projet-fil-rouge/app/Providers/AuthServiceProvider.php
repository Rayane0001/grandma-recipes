<?php

namespace App\Providers;

use App\Models\SuiviExecution;
use App\Policies\SuiviExecutionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider {
    /**
     * Les mappings des Policies.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
        Tache::class => TachePolicy::class,
    ];

    /**
     * Enregistrer les services d'authentification/autorisation.
     */
    public function boot() {
        $this->registerPolicies();

        Gate::define('delete-tache', function ($user, $tache) {
            return $user->id === $tache->user_id;
        });
    }
}
