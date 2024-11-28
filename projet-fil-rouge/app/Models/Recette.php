<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recette extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'description', 'categorie', 'visuel', 'temps_preparation', 'nb_personnes', 'cout', 'user_id'
    ];

    /**
     * Relation ManyToOne : Une recette appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
