<?php

namespace App\Repositories;

use App\Interfaces\CategoriaInterface;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;

class CategoriaRepository implements CategoriaInterface
{
    public function getAll(): Collection
    {
        return Categoria::all();
    }

    public function getById(int $id): ?Categoria
    {
        return Categoria::find($id);
    }

    public function create(array $data): Categoria
    {
        return Categoria::create($data);
    }

    public function update(int $id, array $data): ?Categoria
    {
        $categoria = Categoria::find($id);

        if (! $categoria) {
            return null;
        }

        $categoria->update($data);

        return $categoria->fresh();
    }

    public function delete(int $id): bool
    {
        $categoria = Categoria::find($id);

        if (! $categoria) {
            return false;
        }

        return (bool) $categoria->delete();
    }

    public function findByName(string $nombre_categoria): Collection
    {
        return Categoria::where('nombre_categoria', 'like', "%{$nombre_categoria}%")->get();
    }

    public function findByState(bool $activa): Collection
    {
        return Categoria::where('activa', $activa)->get();
    }
}
