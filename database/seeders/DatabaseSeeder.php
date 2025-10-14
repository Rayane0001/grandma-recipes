<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Appelle le UsersSeeder pour créer les utilisateurs
        $this->call([
            IngredientSeeder::class,
            UsersSeeder::class,
            RecetteSeeder::class, // Crée les recettes associées
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
