<?php

namespace App\Repositories;

use App\Interfaces\InsumoInterface;
use App\Models\Insumo;
use Illuminate\Database\Eloquent\Collection;

class InsumoRepository implements InsumoInterface
{
    public function getAll(): Collection
    {
        return Insumo::all();
    }

    public function getById(int $id): ?Insumo
    {
        return Insumo::find($id);
    }

    public function create(array $data): Insumo
    {
        return Insumo::create($data);
    }

    public function update(int $id, array $data): ?Insumo
    {
        $insumo = Insumo::find($id);

        if (! $insumo) {
            return null;
        }

        $insumo->update($data);

        return $insumo->fresh();
    }

    public function delete(int $id): bool
    {
        $insumo = Insumo::find($id);

        if (! $insumo) {
            return false;
        }

        return (bool) $insumo->delete();
    }

    public function findByName(string $nombre_insumo): Collection
    {
        return Insumo::where('nombre_insumo', 'like', "%{$nombre_insumo}%")->get();
    }

    public function findByUnit(string $unidad_medida): Collection
    {
        return Insumo::where('unidad_medida', $unidad_medida)->get();
    }

    public function findByStock(float $stock_actual): Collection
    {
        return Insumo::where('stock_actual', '<=', $stock_actual)->get();
    }
}
