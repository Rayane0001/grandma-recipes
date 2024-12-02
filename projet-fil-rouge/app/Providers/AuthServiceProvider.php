<?php

namespace App\Providers;

use App\Models\SuiviExecution;
use App\Policies\SuiviExecutionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider {
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
        Tache::class => TachePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot() {
        $this->registerPolicies();

        Gate::define('delete-tache', function ($user, $tache) {
            return $user->id === $tache->user_id;
        });

        Gate::define('update-tache', function ($user, $tache) {
            return $user->id === $tache->user_id;
        });

        Gate::define('admin-only', function ($user) {
            return $user->role === 'admin';
        });
    }
}
