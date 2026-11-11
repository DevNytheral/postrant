<?php

namespace App\Repositories;

use App\Interfaces\ProductoInsumoInterface;
use App\Models\ProductoInsumo;
use Illuminate\Database\Eloquent\Collection;

class ProductoInsumoRepository implements ProductoInsumoInterface
{
    public function getAll(): Collection
    {
        return ProductoInsumo::with(['producto', 'insumo'])->get();
    }

    public function getById(int $id): ?ProductoInsumo
    {
        return ProductoInsumo::with(['producto', 'insumo'])->find($id);
    }

    public function create(array $data): ProductoInsumo
    {
        return ProductoInsumo::create($data);
    }

    public function update(int $id, array $data): ?ProductoInsumo
    {
        $productoInsumo = ProductoInsumo::find($id);

        if (! $productoInsumo) {
            return null;
        }

        $productoInsumo->update($data);

        return $productoInsumo->fresh(['producto', 'insumo']);
    }

    public function delete(int $id): bool
    {
        $productoInsumo = ProductoInsumo::find($id);

        if (! $productoInsumo) {
            return false;
        }

        return (bool) $productoInsumo->delete();
    }

    public function findByProduct(int $id_producto): Collection
    {
        return ProductoInsumo::with(['producto', 'insumo'])
            ->where('id_producto', $id_producto)
            ->get();
    }

    public function findBySupply(int $id_insumo): Collection
    {
        return ProductoInsumo::with(['producto', 'insumo'])
            ->where('id_insumo', $id_insumo)
            ->get();
    }

    public function findByQuantity(float $cantidad_requerida): Collection
    {
        return ProductoInsumo::with(['producto', 'insumo'])
            ->where('cantidad_requerida', '>=', $cantidad_requerida)
            ->get();
    }
}
