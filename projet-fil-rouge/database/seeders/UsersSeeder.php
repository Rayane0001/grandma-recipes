<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder {
    public function run(): void {
        // Créer un utilisateur admin
        User::factory([
            'name' => "Robert Duchmol",
            'email' => "robert.duchmol@domain.fr",
            'password' => Hash::make('GrosSecret'),
            'role' => Role::ADMIN, // Rôle admin
        ])->create();

        // Créer des utilisateurs normaux
        User::factory(3)->create();

        // Créer un utilisateur visiteur
        User::factory([
            'name' => "Jean Visiteur",
            'email' => "jean.visiteur@domain.fr",
            'password' => Hash::make('password'),
            'role' => Role::VISITEUR, // Rôle visiteur
        ])->create();
    }
}
