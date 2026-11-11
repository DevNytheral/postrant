<?php

namespace App\Services;

use App\Interfaces\MesaInterface;

class MesaService
{
    protected MesaInterface $mesaRepository;

    public function __construct(MesaInterface $mesaRepository)
    {
        $this->mesaRepository = $mesaRepository;
    }

    public function getAll()
    {
        return $this->mesaRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->mesaRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->mesaRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->mesaRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->mesaRepository->delete($id);
    }

    public function findByNumero(string $numero_mesa)
    {
        return $this->mesaRepository->findByNumero($numero_mesa);
    }

    public function findByEstado(string $estado)
    {
        return $this->mesaRepository->findByEstado($estado);
    }

    public function findByUbicacion(string $ubicacion)
    {
        return $this->mesaRepository->findByUbicacion($ubicacion);
    }

    public function getMesasActivas()
    {
        return $this->mesaRepository->getMesasActivas();
    }
}
