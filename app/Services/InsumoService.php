<?php

namespace App\Services;

use App\Interfaces\InsumoInterface;

class InsumoService
{
    protected InsumoInterface $insumoRepository;

    public function __construct(InsumoInterface $insumoRepository)
    {
        $this->insumoRepository = $insumoRepository;
    }

    // Traer todos los registros
    public function getAll()
    {
        return $this->insumoRepository->getAll();
    }

    // Buscar por ID
    public function getById(int $id)
    {
        return $this->insumoRepository->getById($id);
    }

    // Crear un registro
    public function create(array $data)
    {
        return $this->insumoRepository->create($data);
    }

    // Actualizar un registro
    public function update(int $id, array $data)
    {
        return $this->insumoRepository->update($id, $data);
    }

    // Eliminar un registro
    public function delete(int $id)
    {
        return $this->insumoRepository->delete($id);
    }

    // Buscar por nombre
    public function findByName(string $nombre_insumo)
    {
        return $this->insumoRepository->findByName($nombre_insumo);
    }

    // Buscar por unidad de medida
    public function findByUnit(string $unidad_medida)
    {
        return $this->insumoRepository->findByUnit($unidad_medida);
    }

    // Buscar por stock actual
    public function findByStock(float $stock_actual)
    {
        return $this->insumoRepository->findByStock($stock_actual);
    }
}
