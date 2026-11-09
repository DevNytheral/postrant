<?php

namespace App\Repositories;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductosRepository
{
    public function paginar(int $porPagina): LengthAwarePaginator
    {
        return Producto::with('categoria')
            ->orderBy('nombre_producto')
            ->paginate($porPagina);
    }

    public function disponibles(): Collection
    {
        return Producto::with('categoria')
            ->where('disponible', true)
            ->orderBy('nombre_producto')
            ->get();
    }

    public function porCategoria(int $idCategoria): Collection
    {
        return Producto::with('categoria')
            ->where('id_categoria', $idCategoria)
            ->orderBy('nombre_producto')
            ->get();
    }

    public function encontrar(int $id): Producto
    {
        return Producto::with('categoria')->findOrFail($id);
    }

    public function crear(array $data): Producto
    {
        return Producto::create($data);
    }

    public function actualizar(Producto $producto, array $data): Producto
    {
        $producto->update($data);

        return $producto->refresh();
    }

    public function eliminar(Producto $producto): bool
    {
        return (bool) $producto->delete();
    }
}