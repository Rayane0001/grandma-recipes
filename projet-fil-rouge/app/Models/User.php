<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'role' => Role::class, // Cast en énumération
    ];

    public function recettes()
    {
        return $this->hasMany(Recette::class);
    }

    protected $attributes = [
        'role' => 'user', // Par défaut, tout utilisateur enregistré est un utilisateur
    ];
}
