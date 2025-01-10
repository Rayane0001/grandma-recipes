<?php

namespace App\Repositories;

use App\Models\Recette;
use Illuminate\Database\Eloquent\Collection;

class RecetteRepository implements IRecetteRepository
{
    public function all(): Collection
    {
        return Recette::all();
    }

    public function find(int $id): Recette
    {
        return Recette::findOrFail($id);
    }

    public function create(array $data): Recette
    {
        return Recette::create($data);
    }

    public function update(int $id, array $data): Recette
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
}
