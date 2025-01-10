<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder {
    public function run(): void {
        // Créer ou mettre à jour l'utilisateur admin
        User::updateOrCreate(
            ['email' => 'robert.duchmol@domain.fr'],
            [
                'name' => 'Robert Duchmol',
                'password' => Hash::make('GrosSecret'), // Assure que le mot de passe est bien hashé
                'role' => Role::ADMIN->value, // Utilise la valeur correcte de l'enum
            ]
        );

        // Créer des utilisateurs normaux via la factory
        User::factory(3)->create();

        // Créer ou mettre à jour un utilisateur visiteur
        User::updateOrCreate(
            ['email' => 'jean.visiteur@domain.fr'],
            [
                'name' => 'Jean Visiteur',
                'password' => Hash::make('password'), // Hash le mot de passe
                'role' => Role::VISITEUR->value, // Utilisation de l'enum
            ]
        );
    }
}
