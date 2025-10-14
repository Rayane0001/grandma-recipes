<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecetteFactory extends Factory
{
    /**
     * Définir l'état par défaut du modèle.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'categorie' => $this->faker->word(),
            'temps_preparation' => $this->faker->numberBetween(10, 120),
            'nb_personnes' => $this->faker->numberBetween(1, 10),
            'cout' => $this->faker->numberBetween(1, 5),
            'user_id' => User::factory(), // Associe chaque recette à un utilisateur créé
        ];
    }
}
