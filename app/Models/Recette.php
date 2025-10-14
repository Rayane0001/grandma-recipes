<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        'rating',
    ];

    /**
     * Cast des attributs pour les types natifs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'temps_preparation' => 'integer',
        'nb_personnes' => 'integer',
        'cout' => 'float',
        'rating' => 'float',
        'user_id' => 'integer',
    ];

    /**
     * Relation avec le modèle User (créateur de la recette).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les ingrédients.
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recette_ingredient')
            ->withPivot('quantite')
            ->withTimestamps();
    }

    /**
     * Relation avec les ratings (avis des utilisateurs sur la recette).
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Calcule le rating moyen de la recette.
     *
     * @return float
     */
    public function calculateAverageRating(): float
    {
        return round($this->ratings()->avg('note') ?? 0.0, 1); // Retourne 0.0 si aucun avis
    }

    /**
     * Met à jour le rating moyen de la recette.
     *
     * @return void
     */
    public function updateAverageRating(): void
    {
        $this->rating = $this->calculateAverageRating();
        $this->save();
    }

    /**
     * Retourne le nombre total de ratings pour cette recette.
     *
     * @return int
     */
    public function ratingsCount(): int
    {
        return $this->ratings()->count();
    }
}
