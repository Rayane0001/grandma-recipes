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
        // Créer 5 utilisateurs avec des recettes associées
        User::factory(5)->create()->each(function ($user) {
            Recette::factory(3)->create(['user_id' => $user->id]);
        });
    }
}
