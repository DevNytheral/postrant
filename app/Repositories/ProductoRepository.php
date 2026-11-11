<?php

namespace App\Repositories;

use App\Interfaces\ProductoInterface;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

class ProductoRepository implements ProductoInterface
{
    public function getAll(): Collection
    {
        return Producto::with('categoria')->get();
    }

    public function getById(int $id): ?Producto
    {
        return Producto::with('categoria')->find($id);
    }

    public function create(array $data): Producto
    {
        return Producto::create($data);
    }

    public function update(int $id, array $data): ?Producto
    {
        $producto = Producto::find($id);

        if (! $producto) {
            return null;
        }

        $producto->update($data);

        return $producto->fresh(['categoria']);
    }

    public function delete(int $id): bool
    {
        $producto = Producto::find($id);

        if (! $producto) {
            return false;
        }

        return (bool) $producto->delete();
    }

    public function findByName(string $nombre_producto): Collection
    {
        return Producto::with('categoria')
            ->where('nombre_producto', 'like', "%{$nombre_producto}%")
            ->get();
    }

    public function findByCategory(int $id_categoria): Collection
    {
        return Producto::with('categoria')
            ->where('id_categoria', $id_categoria)
            ->get();
    }

    public function findByState(bool $disponible): Collection
    {
        return Producto::with('categoria')
            ->where('disponible', $disponible)
            ->get();
    }
}
