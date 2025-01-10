<?php

namespace App\Policies;

use App\Models\Recette;
use App\Models\User;
use App\Enums\Role;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Log;

class RecettePolicy
{
    use HandlesAuthorization;

    /**
     * Permet à l'administrateur d'avoir toutes les permissions.
     *
     * @param  \App\Models\User  $user
     * @param  string  $ability
     * @return bool|null
     */
    public function before(User $user, $ability)
    {
        if ($user->role === Role::ADMIN) {
            Log::info("User ID {$user->id} is ADMIN. Accès accordé pour l'action {$ability}.");
            return true;
        }
    }

    /**
     * Détermine si l'utilisateur peut afficher la recette.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Recette  $recette
     * @return bool
     */
    public function view(User $user, Recette $recette)
    {
        // Tous les utilisateurs authentifiés peuvent voir les recettes
        return true;
    }

    /**
     * Détermine si l'utilisateur peut créer une recette.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user)
    {
        $canCreate = $user->role === Role::USER || $user->role === Role::ADMIN;
        Log::info("Vérification de la permission 'create' pour l'utilisateur ID {$user->id}: " . ($canCreate ? 'Oui' : 'Non'));
        return $canCreate;
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour la recette.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Recette  $recette
     * @return bool
     */
    public function update(User $user, Recette $recette)
    {
        $canUpdate = $user->id === $recette->user_id;
        Log::info("Vérification de la permission 'update' pour l'utilisateur ID {$user->id} sur Recette ID {$recette->id}: " . ($canUpdate ? 'Oui' : 'Non'));
        return $canUpdate;
    }

    /**
     * Détermine si l'utilisateur peut supprimer la recette.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Recette  $recette
     * @return bool
     */
    public function delete(User $user, Recette $recette)
    {
        // Seuls les admins peuvent supprimer les recettes (les admins ont déjà tous les droits via before)
        // Donc cette méthode n'est appelée que pour les utilisateurs non-admin
        $canDelete = false;
        Log::info("Vérification de la permission 'delete' pour l'utilisateur ID {$user->id} sur Recette ID {$recette->id}: " . ($canDelete ? 'Oui' : 'Non'));
        return $canDelete;
    }
}
