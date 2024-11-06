<?php

namespace Database\Factories;

use App\Models\Recette;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecetteFactory extends Factory
{
    protected $model = Recette::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'categorie' => $this->faker->randomElement(['entrée', 'plat', 'dessert']),
            'visuel' => $this->faker->imageUrl(),
            'temps_preparation' => $this->faker->numberBetween(10, 120),
            'nb_personnes' => $this->faker->numberBetween(1, 10),
            'cout' => $this->faker->numberBetween(1, 5),
        ];
    }
}
