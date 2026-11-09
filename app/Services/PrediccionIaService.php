<?php

namespace App\Services;
use App\Interfaces\PrediccionIaInterface;

class PrediccionIaService
{
    protected PrediccionIaInterface $PrediccionIaRepository;

    public function __construct(PrediccionIaInterface $PrediccionIaRepository)
    {
        $this->PrediccionIaRepository = $PrediccionIaRepository;
    }

    public function getAll(){
        return $this->PrediccionIaRepository->getAll();
    }

    public function getById(int $id){
        return $this->PrediccionIaRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->PrediccionIaRepository->create($data);
    }

    public function update(int $id, array $data)
     {
        return $this->PrediccionIaRepository->update($id, $data);
     }

    public function delete(int $id)
    {
        return $this->PrediccionIaRepository->delete($id);
    }

    // Los servicios prediccion IA
    public function getByInsumo(int $id_insumo)
    {
        return $this->PrediccionIaRepository->getByInsumo($id_insumo);
    }

    public function getByNivelRiesgo(string $nivel_riesgo)
    {
        return $this->PrediccionIaRepository->getByNivelRiesgo($nivel_riesgo);
    }

    public function getByEstado(string $estado)
    {
        return $this->PrediccionIaRepository->getByEstado($estado);
    }

    public function getByHorizonteDias(int $horizonte_dias)
    {
        return $this->PrediccionIaRepository->getByHorizonteDias($horizonte_dias);
    }
}