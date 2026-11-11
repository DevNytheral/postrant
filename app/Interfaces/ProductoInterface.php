<?php

namespace App\Interfaces;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

interface ProductoInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Producto;

    public function create(array $data): Producto;

    public function update(int $id, array $data): ?Producto;

    public function delete(int $id): bool;

    public function findByName(string $nombre_producto): Collection;

    public function findByCategory(int $id_categoria): Collection;

    public function findByState(bool $disponible): Collection;
}
