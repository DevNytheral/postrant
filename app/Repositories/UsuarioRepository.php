<?php

namespace App\Repositories;

use App\Interfaces\UsuarioInterface;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository implements UsuarioInterface
{
    public function getAll(): Collection
    {
        return Usuario::with('rol')->get();
    }

    public function getById(int $id): ?Usuario
    {
        return Usuario::with('rol')->find($id);
    }

    public function create(array $data): Usuario
    {
        return Usuario::create($data);
    }

    public function update(int $id, array $data): ?Usuario
    {
        $usuario = Usuario::find($id);

        if (! $usuario) {
            return null;
        }

        $usuario->update($data);

        return $usuario->fresh(['rol']);
    }

    public function delete(int $id): bool
    {
        $usuario = Usuario::find($id);

        if (! $usuario) {
            return false;
        }

        return (bool) $usuario->delete();
    }

    public function findByRol(int $id_rol): Collection
    {
        return Usuario::with('rol')
            ->where('id_rol', $id_rol)
            ->get();
    }

    public function findByEstado(string $estado): Collection
    {
        return Usuario::with('rol')
            ->where('estado', $estado)
            ->get();
    }

    public function findByIdentificacion(string $identificacion): ?Usuario
    {
        return Usuario::with('rol')
            ->where('num_identificacion', $identificacion)
            ->first();
    }

    public function findByCorreo(string $correo): ?Usuario
    {
        return Usuario::with('rol')
            ->where('correo', $correo)
            ->first();
    }

    public function findByUsername(string $username): ?Usuario
    {
        return Usuario::with('rol')
            ->where('nombre_usuario', $username)
            ->first();
    }

    public function findByUsernameOrEmail(string $login): ?Usuario
    {
        return Usuario::with('rol')
            ->where('nombre_usuario', $login)
            ->orWhere('correo', $login)
            ->first();
    }
}
