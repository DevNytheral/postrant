<?php

namespace App\Repositories;

use App\Interfaces\CategoriaInterface;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;

class CategotiasRepository implements CategoriaInterface
{
    // Obtener todas las categorías
    public function getAllCategorias(): Collection
    {
        return Categoria::all();
    }

    // Buscar una categoría por su ID
    public function getByIdCategoria(int $idcategoria): Categoria
    {
        return Categoria::findOrFail($idcategoria);
    }

    // Crear una nueva categoría
    public function create(array $data): Categoria
    {
        return Categoria::create($data);
    }

    // Actualizar una categoría existente
    public function update(int $id, array $data): Categoria
    {
        $categoria = Categoria::findOrFail($id);

        $categoria->update($data);

        return $categoria->refresh();
    }

    // Eliminar una categoría
    public function delete(int $id): bool
    {
        $categoria = Categoria::findOrFail($id);

        return $categoria->delete();
    }

    public function findByActiva(bool $activa): Collection
    {
        return Categoria::where('activa', $activa)->get();
    }
}
