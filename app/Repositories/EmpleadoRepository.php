<?php

namespace App\Repositories;

use App\Interfaces\EmpleadoInterface;
use App\Models\Empleado;
use Illuminate\Database\Eloquent\Collection;

class EmpleadoRepository implements EmpleadoInterface
{
    public function getAll(): Collection
    {
        return Empleado::with('rol')->get();
    }

    public function getById(int $id): ?Empleado
    {
        return Empleado::with('rol')->find($id);
    }

    public function create(array $data): Empleado
    {
        return Empleado::create($data);
    }

    public function update(int $id, array $data): ?Empleado
    {
        $empleado = Empleado::find($id);

        if (! $empleado) {
            return null;
        }

        $empleado->update($data);

        return $empleado->fresh(['rol']);
    }

    public function delete(int $id): bool
    {
        $empleado = Empleado::find($id);

        if (! $empleado) {
            return false;
        }

        return (bool) $empleado->delete();
    }

    public function findByRol(int $id_rol): Collection
    {
        return Empleado::with('rol')
            ->where('id_rol', $id_rol)
            ->get();
    }

    public function findByEstado(string $estado): Collection
    {
        return Empleado::with('rol')
            ->where('estado', $estado)
            ->get();
    }

    public function findByIdentificacion(string $identificacion): ?Empleado
    {
        return Empleado::with('rol')
            ->where('num_identificacion', $identificacion)
            ->first();
    }

    public function findByCorreo(string $correo): ?Empleado
    {
        return Empleado::with('rol')
            ->where('correo', $correo)
            ->first();
    }

    public function findByUsername(string $username): ?Empleado
    {
        return Empleado::with('rol')
            ->where('nombre_usuario', $username)
            ->first();
    }

    public function findByUsernameOrEmail(string $login): ?Empleado
    {
        return Empleado::with('rol')
            ->where('nombre_usuario', $login)
            ->orWhere('correo', $login)
            ->first();
    }
}
