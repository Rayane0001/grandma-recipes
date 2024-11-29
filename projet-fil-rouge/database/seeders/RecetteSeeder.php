<?php

namespace Database\Seeders;

use App\Models\Recette;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecetteSeeder extends Seeder
{
    /**
     * Exécute les seeds.
     */
    public function run(): void
    {
        // Créer 5 utilisateurs et leur associer 3 recettes chacun
        User::factory(5)->create()->each(function (User $user) {
            // Pour chaque utilisateur créé, générer 3 recettes associées
            Recette::factory(3)->create([
                'user_id' => $user->id, // Associer les recettes à cet utilisateur
            ]);
        });
    }
}
