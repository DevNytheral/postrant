<?php

namespace App\Services;

use App\Interfaces\CategoriaInterface;
use App\Models\Categoria;
use App\Repositories\Contracts\CategoriasRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CategoriaService implements CategoriaInterface
{
    public function __construct(
        private readonly CategoriasRepositoryInterface $categorias
    ) {
    }

    public function listarPaginado(int $porPagina = 10): LengthAwarePaginator
    {
        return $this->categorias->paginar($porPagina);
    }

    public function listarActivas(): Collection
    {
        return $this->categorias->activas();
    }

    public function obtenerPorId(int $id): Categoria
    {
        return $this->categorias->encontrar($id);
    }

    public function crear(array $data): Categoria
    {
        return $this->categorias->crear($data);
    }

    public function actualizar(Categoria $categoria, array $data): Categoria
    {
        return $this->categorias->actualizar($categoria, $data);
    }

    public function eliminar(Categoria $categoria): bool
    {
        return $this->categorias->eliminar($categoria);
    }

    public function cambiarEstado(Categoria $categoria): Categoria
    {
        return $this->categorias->actualizar($categoria, ['activa' => ! $categoria->activa]);
    }
}