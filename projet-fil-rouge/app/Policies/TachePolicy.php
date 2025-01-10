<?php

namespace App\Policies;

use App\Models\Recette;
use App\Models\User;

class TachePolicy
{
    /**
     * Accorder tous les droits aux administrateurs.
     */
    public function before(User $user, $ability)
    {
        if ($user->role === 'admin') {
            return true; // L'admin a tous les droits
        }
    }

    /**
     * Vérifie si l'utilisateur peut créer une recette.
     */
    public function create(User $user)
    {
        return $user->role !== 'visiteur'; // Tous sauf visiteurs peuvent créer
    }

    /**
     * Vérifie si l'utilisateur peut modifier une recette.
     */
    public function update(User $user, Recette $recette)
    {
        return $user->id === $recette->user_id || $user->role === 'admin';
    }

    /**
     * Vérifie si l'utilisateur peut supprimer une recette.
     */
    public function delete(User $user, Recette $recette)
    {
        return $user->role === 'admin';
    }
}
