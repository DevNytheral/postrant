<?php

namespace App\Services\Contracts;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductosInterface
{
    //Lista paginada con su categoría cargada (evita consultas N+1). */
    public function listarPaginado(int $porPagina = 10): LengthAwarePaginator;

    //Productos disponibles en cocina (disponible = true). */
    public function listarDisponibles(): Collection;

    //Productos de una categoría específica. */
    public function listarPorCategoria(int $idCategoria): Collection;

    public function obtenerPorId(int $id): Producto;

    public function crear(array $data): Producto;

    public function actualizar(Producto $producto, array $data): Producto;

    public function eliminar(Producto $producto): bool;

    // Cambia disponible: true <-> false.
    public function cambiarDisponibilidad(Producto $producto): Producto;
}