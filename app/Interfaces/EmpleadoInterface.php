<?php

namespace App\Interfaces;

use App\Models\Empleado;
use Illuminate\Database\Eloquent\Collection;

interface EmpleadoInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Empleado;

    public function create(array $data): Empleado;

    public function update(int $id, array $data): ?Empleado;

    public function delete(int $id): bool;

    public function findByRol(int $id_rol): Collection;

    public function findByEstado(string $estado): Collection;

    public function findByIdentificacion(string $identificacion): ?Empleado;

    public function findByCorreo(string $correo): ?Empleado;

    public function findByUsername(string $username): ?Empleado;

    public function findByUsernameOrEmail(string $login): ?Empleado;
}
