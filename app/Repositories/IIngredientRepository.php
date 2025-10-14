<?php

namespace App\Repositories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

interface IIngredientRepository
{
    /**
     * Récupère tous les ingrédients, éventuellement filtrés par catégorie.
     */
    public function all(string $cat = 'All'): Collection;

    /**
     * Trouve un ingrédient par son ID.
     */
    public function find(int $id): Ingredient;

    /**
     * Crée un nouvel ingrédient.
     */
    public function create(array $data): Ingredient;

    /**
     * Met à jour un ingrédient existant.
     */
    public function update(int $id, array $data): Ingredient;

    /**
     * Supprime un ingrédient par son ID.
     */
    public function delete(int $id): void;

    /**
     * Récupère les catégories d'ingrédients distinctes.
     */
    public function categories(): array;

    /**
     * Gère l'upload d'une image pour un ingrédient.
     */
    public function uploadImage(UploadedFile $file, int $id): Ingredient;
}
