<?php

namespace App\Services;

use App\Interfaces\ProductoInterface;

class ProductoService
{
    protected ProductoInterface $productoRepository;

    public function __construct(ProductoInterface $productoRepository)
    {
        $this->productoRepository = $productoRepository;
    }

    public function getAll()
    {
        return $this->productoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->productoRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->productoRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->productoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->productoRepository->delete($id);
    }

    public function findByName(string $nombre_producto)
    {
        return $this->productoRepository->findByName($nombre_producto);
    }

    public function findByCategory(int $id_categoria)
    {
        return $this->productoRepository->findByCategory($id_categoria);
    }

    public function findByState(bool $disponible)
    {
        return $this->productoRepository->findByState($disponible);
    }
}
