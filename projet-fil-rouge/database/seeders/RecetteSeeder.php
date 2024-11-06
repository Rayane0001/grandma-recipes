<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recette;

class RecetteSeeder extends Seeder
{
    public function run()
    {
        Recette::factory()->count(10)->create();
    }
}
