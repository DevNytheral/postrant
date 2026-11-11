<?php

namespace App\Services;

use App\Interfaces\UsuarioInterface;
use Illuminate\Support\Facades\Hash;

class UsuarioService
{
    protected UsuarioInterface $usuarioRepository;

    public function __construct(UsuarioInterface $usuarioRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
    }

    public function getAll()
    {
        return $this->usuarioRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->usuarioRepository->getById($id);
    }

    public function create(array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->usuarioRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->usuarioRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->usuarioRepository->delete($id);
    }

    public function findByRol(int $id_rol)
    {
        return $this->usuarioRepository->findByRol($id_rol);
    }

    public function findByEstado(string $estado)
    {
        return $this->usuarioRepository->findByEstado($estado);
    }

    public function findByIdentificacion(string $identificacion)
    {
        return $this->usuarioRepository->findByIdentificacion($identificacion);
    }

    public function findByCorreo(string $correo)
    {
        return $this->usuarioRepository->findByCorreo($correo);
    }
}
