<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recette extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'description',
        'categorie',
        'temps_preparation',
        'nb_personnes',
        'cout',
        'image',
        'user_id',
    ];

    /**
     * Relation avec le modèle User.
     *
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recette_ingredient')
            ->withPivot('quantite')
            ->withTimestamps();
    }
}
