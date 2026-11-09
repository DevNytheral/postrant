<?php

namespace App\Services;

use App\Models\Producto;
use App\Repositories\ProductosRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductosService
{
    public function __construct(
        private readonly ProductosRepository $productos
    ) {
    }

    public function listarPaginado(int $porPagina = 10): LengthAwarePaginator
    {
        return $this->productos->paginar($porPagina);
    }

    public function listarDisponibles(): Collection
    {
        return $this->productos->disponibles();
    }

    public function listarPorCategoria(int $idCategoria): Collection
    {
        return $this->productos->porCategoria($idCategoria);
    }

    public function obtenerPorId(int $id): Producto
    {
        return $this->productos->encontrar($id);
    }

    public function crear(array $data): Producto
    {
        return $this->productos->crear($data);
    }

    public function actualizar(Producto $producto, array $data): Producto
    {
        return $this->productos->actualizar($producto, $data);
    }

    public function eliminar(Producto $producto): bool
    {
        return $this->productos->eliminar($producto);
    }

    public function cambiarDisponibilidad(Producto $producto): Producto
    {
        return $this->productos->actualizar($producto, ['disponible' => ! $producto->disponible]);
    }
}