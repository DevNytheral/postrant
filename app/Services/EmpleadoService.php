<?php

namespace App\Services;

use App\Interfaces\EmpleadoInterface;
use Illuminate\Support\Facades\Hash;

class EmpleadoService
{
    protected EmpleadoInterface $empleadoRepository;

    public function __construct(EmpleadoInterface $empleadoRepository)
    {
        $this->empleadoRepository = $empleadoRepository;
    }

    public function getAll()
    {
        return $this->empleadoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->empleadoRepository->getById($id);
    }

    public function create(array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->empleadoRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->empleadoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->empleadoRepository->delete($id);
    }

    public function findByRol(int $id_rol)
    {
        return $this->empleadoRepository->findByRol($id_rol);
    }

    public function findByEstado(string $estado)
    {
        return $this->empleadoRepository->findByEstado($estado);
    }

    public function findByIdentificacion(string $identificacion)
    {
        return $this->empleadoRepository->findByIdentificacion($identificacion);
    }

    public function findByCorreo(string $correo)
    {
        return $this->empleadoRepository->findByCorreo($correo);
    }
}
