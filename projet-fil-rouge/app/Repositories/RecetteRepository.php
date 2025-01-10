<?php

namespace App\Repositories;

use App\Models\Recette;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RecetteRepository implements IRecetteRepository
{
    public function all(string $cat = 'All'): Collection
    {
        return $cat === 'All' ? Recette::all() : Recette::where('categorie', $cat)->get();
    }

    public function find(int $id): object
    {
        return Recette::findOrFail($id);
    }

    public function create(array $data): object
    {
        return Recette::create($data);
    }

    public function update(int $id, array $data): object
    {
        $recette = Recette::findOrFail($id);
        $recette->update($data);
        return $recette;
    }

    public function delete(int $id): void
    {
        $recette = Recette::findOrFail($id);
        $recette->delete();
    }

    public function categories(): array
    {
        // Récupère toutes les catégories distinctes
        return Recette::distinct('categorie')->pluck('categorie')->toArray();
    }

    public function uploadImage(UploadedFile $file, int $id): object
    {
        $recette = Recette::findOrFail($id);

        // Génère un nom de fichier unique
        $filename = sprintf(
            'recette_%d_%s.%s',
            $id,
            time(),
            $file->getClientOriginalExtension()
        );

        // Stocke l'image
        $path = $file->storeAs('recettes', $filename, 'public');

        // Supprime l'ancienne image si elle existe
        if ($recette->image) {
            Storage::disk('public')->delete($recette->image);
        }

        // Met à jour la recette avec le chemin de l'image
        $recette->update(['image' => $path]);

        return $recette;
    }
}
