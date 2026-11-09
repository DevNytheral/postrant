<?php

namespace App\Services;
use App\Interfaces\ProveedorInterface;

class ProveedorService
{
    protected ProveedorInterface $ProveedorRepository;

    public function __construct(ProveedorInterface $ProveedorRepository)
    {
        $this->ProveedorRepository = $ProveedorRepository;
    }

    public function getAll(){
        return $this->ProveedorRepository->getAll();
    }

    public function getById(int $id){
        return $this->ProveedorRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->ProveedorRepository->create($data);
    }

    public function update(int $id, array $data)
     {
        return $this->ProveedorRepository->update($id, $data);
     }

    public function delete(int $id)
    {
        return $this->ProveedorRepository->delete($id);
    }

    // Los servicios proveedor
    public function getByEstado(string $estado)
    {
        return $this->ProveedorRepository->getByEstado($estado);
    }

    public function findByNit(string $nit)
    {
        return $this->ProveedorRepository->findByNit($nit);
    }

    public function findByRazonSocial(string $razon_social)
    {
        return $this->ProveedorRepository->findByRazonSocial($razon_social);
    }

    public function findByCorreo(string $correo)
    {
        return $this->ProveedorRepository->findByCorreo($correo);
    }
}