<?php

namespace App\Interfaces;

use App\Models\ProductoInsumo;
use Illuminate\Database\Eloquent\Collection;

interface ProductoInsumoInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?ProductoInsumo;

    public function create(array $data): ProductoInsumo;

    public function update(int $id, array $data): ?ProductoInsumo;

    public function delete(int $id): bool;

    public function findByProduct(int $id_producto): Collection;

    public function findBySupply(int $id_insumo): Collection;

    public function findByQuantity(float $cantidad_requerida): Collection;
}
