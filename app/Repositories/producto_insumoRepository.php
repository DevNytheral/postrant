<?php

namespace App\Repositories;

use App\Models\ProductoInsumo;
use Illuminate\Support\Collection;

class Producto_InsumoRepository
{
    public function todos(): Collection
    {
        return ProductoInsumo::with(['producto', 'insumo'])
            ->orderBy('id_producto')
            ->get();
    }

    public function porProducto(int $idProducto): Collection
    {
        return ProductoInsumo::with('insumo')
            ->where('id_producto', $idProducto)
            ->orderBy('id_producto_insumo')
            ->get();
    }

    public function porInsumo(int $idInsumo): Collection
    {
        return ProductoInsumo::with('producto')
            ->where('id_insumo', $idInsumo)
            ->orderBy('id_producto_insumo')
            ->get();
    }

    public function encontrar(int $id): ProductoInsumo
    {
        return ProductoInsumo::with(['producto', 'insumo'])->findOrFail($id);
    }

    /**
     * Indica si el insumo ya está en la receta del producto.
     * Con $ignorarId se excluye un registro (útil al actualizar).
     */
    public function existeCombinacion(int $idProducto, int $idInsumo, ?int $ignorarId = null): bool
    {
        return ProductoInsumo::where('id_producto', $idProducto)
            ->where('id_insumo', $idInsumo)
            ->when($ignorarId, fn ($query) => $query->where('id_producto_insumo', '!=', $ignorarId))
            ->exists();
    }

    public function crear(array $data): ProductoInsumo
    {
        return ProductoInsumo::create($data);
    }

    public function actualizar(ProductoInsumo $productoInsumo, array $data): ProductoInsumo
    {
        $productoInsumo->update($data);

        return $productoInsumo->refresh();
    }

    public function eliminar(ProductoInsumo $productoInsumo): bool
    {
        return (bool) $productoInsumo->delete();
    }
}