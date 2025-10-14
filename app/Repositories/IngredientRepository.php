<?php

namespace App\Repositories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class IngredientRepository implements IIngredientRepository
{
    /**
     * Récupère tous les ingrédients.
     */
    public function all(string $cat = 'All'): Collection
    {
        if ($cat === 'All') {
            return Ingredient::all();
        }

        return Ingredient::where('categorie', $cat)->get();
    }

    /**
     * Trouve un ingrédient par son ID.
     */
    public function find(int $id): Ingredient
    {
        return Ingredient::findOrFail($id);
    }

    /**
     * Crée un nouvel ingrédient.
     */
    public function create(array $data): Ingredient
    {
        return Ingredient::create($data);
    }

    /**
     * Met à jour un ingrédient existant.
     */
    public function update(int $id, array $data): Ingredient
    {
        $ingredient = Ingredient::findOrFail($id);
        $ingredient->update($data);
        return $ingredient;
    }

    /**
     * Supprime un ingrédient par son ID.
     */
    public function delete(int $id): void
    {
        $ingredient = Ingredient::findOrFail($id);

        // Supprime l'image associée, si elle existe
        if ($ingredient->image && Storage::disk('public')->exists($ingredient->image)) {
            Storage::disk('public')->delete($ingredient->image);
        }

        $ingredient->delete();
    }

    /**
     * Récupère les catégories d'ingrédients distinctes.
     */
    public function categories(): array
    {
        return Ingredient::distinct('categorie')->pluck('categorie')->toArray();
    }

    /**
     * Gère l'upload d'une image pour un ingrédient.
     */
    public function uploadImage(UploadedFile $file, int $id): Ingredient
    {
        $ingredient = Ingredient::findOrFail($id);

        // Génère un nom unique pour l'image
        $filename = sprintf('ingredient_%d_%s.%s', $id, time(), $file->extension());

        // Sauvegarde l'image dans le dossier 'ingredients'
        $path = $file->storeAs('ingredients', $filename, 'public');

        // Supprime l'ancienne image si elle existe
        if ($ingredient->image && Storage::disk('public')->exists($ingredient->image)) {
            Storage::disk('public')->delete($ingredient->image);
        }

        // Met à jour l'attribut image de l'ingrédient
        $ingredient->update(['image' => $path]);

        return $ingredient;
    }
}
