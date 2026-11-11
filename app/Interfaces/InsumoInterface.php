<?php

namespace App\Interfaces;

use App\Models\Insumo;
use Illuminate\Database\Eloquent\Collection;

interface InsumoInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Insumo;

    public function create(array $data): Insumo;

    public function update(int $id, array $data): ?Insumo;

    public function delete(int $id): bool;

    public function findByName(string $nombre_insumo): Collection;

    public function findByUnit(string $unidad_medida): Collection;

    public function findByStock(float $stock_actual): Collection;
}
