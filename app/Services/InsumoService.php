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

    public function getAll()
    {
        return $this->insumoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->insumoRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->insumoRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->insumoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->insumoRepository->delete($id);
    }

    public function findByName(string $nombre_insumo)
    {
        return $this->insumoRepository->findByName($nombre_insumo);
    }

    public function findByUnit(string $unidad_medida)
    {
        return $this->insumoRepository->findByUnit($unidad_medida);
    }

    public function findByStock(float $stock_actual)
    {
        return $this->insumoRepository->findByStock($stock_actual);
    }
}
