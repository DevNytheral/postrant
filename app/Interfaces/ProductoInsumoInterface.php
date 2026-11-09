<?php

namespace App\Interfaces;

use App\Models\ProductoInsumo;
use Illuminate\Support\Collection;

interface Productos_InsumosInterface
{
    /** Todas las reglas de receta, con producto e insumo cargados. */
    public function listar(): Collection;

    /** Receta (ficha técnica) de un producto: sus insumos y cantidades. */
    public function listarPorProducto(int $idProducto): Collection;

    /** Productos que usan un insumo determinado. */
    public function listarPorInsumo(int $idInsumo): Collection;

    /** @throws \Illuminate\Database\Eloquent\ModelNotFoundException */
    public function obtenerPorId(int $id): ProductoInsumo;

    /**
     * Agrega un insumo a la receta de un producto.
     */
    public function crear(array $data): ProductoInsumo;

    public function actualizar(ProductoInsumo $productoInsumo, array $data): ProductoInsumo;

    public function eliminar(ProductoInsumo $productoInsumo): bool;
}