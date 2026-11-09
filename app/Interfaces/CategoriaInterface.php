<?php

namespace App\Interfaces;

use App\Models\Categoria;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CategoriaInterface
{
    /** Lista paginada de categorías. */
    public function listarPaginado(int $porPagina = 10): LengthAwarePaginator;

    /** Categorías visibles para la venta (activa = true). */
    public function listarActivas(): Collection;

    /** @throws \Illuminate\Database\Eloquent\ModelNotFoundException */
    public function obtenerPorId(int $id): Categoria;

    public function crear(array $data): Categoria;

    public function actualizar(Categoria $categoria, array $data): Categoria;

    public function eliminar(Categoria $categoria): bool;

    /** Cambia activa: true <-> false. */
    public function cambiarEstado(Categoria $categoria): Categoria;
}