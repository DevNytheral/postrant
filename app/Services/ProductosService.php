<?php

namespace App\Services;

use App\Interfaces\ProductosInterface;

class ProductosService
{
    protected ProductosInterface $productosRepository;

    public function __construct(ProductosInterface $productosRepository)
    {
        $this->productosRepository = $productosRepository;
    }

    // Traer todos los registros
    public function getAll()
    {
        return $this->productosRepository->getAll();
    }

    // Buscar por ID
    public function getById(int $id)
    {
        return $this->productosRepository->getById($id);
    }

    // Crear un registro
    public function create(array $data)
    {
        return $this->productosRepository->create($data);
    }

    // Actualizar un registro
    public function update(int $id, array $data)
    {
        return $this->productosRepository->update($id, $data);
    }

    // Eliminar un registro
    public function delete(int $id)
    {
        return $this->productosRepository->delete($id);
    }

    // Buscar por nombre
    public function findByName(string $nombre_producto)
    {
        return $this->productosRepository->findByName($nombre_producto);
    }

    // Buscar por categoría
    public function findByCategory(int $id_categoria)
    {
        return $this->productosRepository->findByCategory($id_categoria);
    }

    // Buscar por disponibilidad
    public function findByState(bool $disponible)
    {
        return $this->productosRepository->findByState($disponible);
    }
}
