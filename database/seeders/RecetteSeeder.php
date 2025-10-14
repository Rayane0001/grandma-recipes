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
            $recettes = Recette::factory(3)->create([
                'user_id' => $user->id, // Associer les recettes à cet utilisateur
            ]);

            // Attacher des ingrédients aléatoires à chaque recette
            foreach ($recettes as $recette) {
                $recette->ingredients()->attach([
                    1 => ['quantite' => '200g'], // Farine
                    2 => ['quantite' => '100g'], // Sucre
                    6 => ['quantite' => '150g'], // Chocolat
                ]);
            }
        });

        // Ajouter une recette spécifique avec des ingrédients
        $recette = Recette::create([
            'nom' => 'Gâteau au chocolat',
            'description' => 'Un délicieux gâteau au chocolat.',
            'categorie' => 'Dessert',
            'temps_preparation' => 45,
            'nb_personnes' => 4,
            'cout' => 3,
            'user_id' => User::inRandomOrder()->first()->id, // Associer à un utilisateur aléatoire
        ]);

        // Attacher des ingrédients spécifiques
        $recette->ingredients()->attach([
            1 => ['quantite' => '200g'], // Farine
            2 => ['quantite' => '100g'], // Sucre
            6 => ['quantite' => '150g'], // Chocolat
        ]);
    }
}
