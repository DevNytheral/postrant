<?php

namespace App\Services;

use App\Interfaces\ProductoInsumoInterface;

class ProductoInsumoService
{
    protected ProductoInsumoInterface $productoInsumoRepository;

    public function __construct(ProductoInsumoInterface $productoInsumoRepository)
    {
        $this->productoInsumoRepository = $productoInsumoRepository;
    }

    public function getAll()
    {
        return $this->productoInsumoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->productoInsumoRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->productoInsumoRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->productoInsumoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->productoInsumoRepository->delete($id);
    }

    public function findByProduct(int $id_producto)
    {
        return $this->productoInsumoRepository->findByProduct($id_producto);
    }

    public function findBySupply(int $id_insumo)
    {
        return $this->productoInsumoRepository->findBySupply($id_insumo);
    }

    public function findByQuantity(float $cantidad_requerida)
    {
        return $this->productoInsumoRepository->findByQuantity($cantidad_requerida);
    }
}
