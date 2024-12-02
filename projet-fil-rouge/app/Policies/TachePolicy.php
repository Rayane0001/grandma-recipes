<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tache;
use Illuminate\Auth\Access\HandlesAuthorization;

class TachePolicy
{
    use HandlesAuthorization;

    /**
     * Accorder tous les droits aux admins avant toute autre vérification.
     */
    public function before(User $user, $ability)
    {
        if ($user->role === 'admin') {
            return true; // L'admin a tous les droits
        }
    }

    /**
     * Vérifie si l'utilisateur peut modifier une tâche.
     */
    public function update(User $user, Tache $tache)
    {
        return $user->id === $tache->user_id; // Seul le créateur peut modifier
    }

    /**
     * Vérifie si l'utilisateur peut supprimer une tâche.
     */
    public function delete(User $user, Tache $tache)
    {
        return $user->role === 'admin'; // Seul un admin peut supprimer
    }

    /**
     * Vérifie si l'utilisateur peut créer une tâche.
     */
    public function create(User $user)
    {
        return true; // Tous les utilisateurs peuvent créer des tâches
    }
}
