<?php

namespace App\Services;

use App\Interfaces\ProveedorInterface;

class ProveedorService
{
    protected ProveedorInterface $proveedorRepository;

    public function __construct(ProveedorInterface $proveedorRepository)
    {
        $this->proveedorRepository = $proveedorRepository;
    }

    public function getAll()
    {
        return $this->proveedorRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->proveedorRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->proveedorRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->proveedorRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->proveedorRepository->delete($id);
    }

    public function getByEstado(string $estado)
    {
        return $this->proveedorRepository->getByEstado($estado);
    }

    public function findByNit(string $nit)
    {
        return $this->proveedorRepository->findByNit($nit);
    }

    public function findByRazonSocial(string $razon_social)
    {
        return $this->proveedorRepository->findByRazonSocial($razon_social);
    }

    public function findByCorreo(string $correo)
    {
        return $this->proveedorRepository->findByCorreo($correo);
    }
}
