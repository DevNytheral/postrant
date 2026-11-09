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

    // Traer todos los registros
    public function getAll()
    {
        return $this->productoInsumoRepository->getAll();
    }

    // Buscar por ID
    public function getById(int $id)
    {
        return $this->productoInsumoRepository->getById($id);
    }

    // Crear un registro
    public function create(array $data)
    {
        return $this->productoInsumoRepository->create($data);
    }

    // Actualizar un registro
    public function update(int $id, array $data)
    {
        return $this->productoInsumoRepository->update($id, $data);
    }

    // Eliminar un registro
    public function delete(int $id)
    {
        return $this->productoInsumoRepository->delete($id);
    }

    // Buscar por producto
    public function findByProduct(int $id_producto)
    {
        return $this->productoInsumoRepository->findByProduct($id_producto);
    }

    // Buscar por insumo
    public function findBySupply(int $id_insumo)
    {
        return $this->productoInsumoRepository->findBySupply($id_insumo);
    }

    // Buscar por cantidad requerida
    public function findByQuantity(float $cantidad_requerida)
    {
        return $this->productoInsumoRepository->findByQuantity($cantidad_requerida);
    }
}
