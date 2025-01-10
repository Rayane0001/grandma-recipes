<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    /**
     * Exécute les seeds.
     */
    public function run(): void
    {
        Ingredient::insert([
            ['nom' => 'Farine', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Sucre', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Beurre', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Lait', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Œufs', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chocolat', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
