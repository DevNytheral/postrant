<?php

namespace App\Interfaces;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;

interface CategoriaInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Categoria;

    public function create(array $data): Categoria;

    public function update(int $id, array $data): ?Categoria;

    public function delete(int $id): bool;

    public function findByName(string $nombre_categoria): Collection;

    public function findByState(bool $activa): Collection;
}
