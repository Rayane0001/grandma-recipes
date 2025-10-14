<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

interface IRecetteRepository
{
    public function all(string $cat = 'All'): Collection;

    public function find(int $id): object;

    public function create(array $data): object;

    public function update(int $id, array $data): object;

    public function delete(int $id): void;

    public function categories(): array;

    public function uploadImage(UploadedFile $file, int $id): object;
}
