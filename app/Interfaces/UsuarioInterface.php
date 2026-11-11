<?php

namespace App\Interfaces;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;

interface UsuarioInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Usuario;

    public function create(array $data): Usuario;

    public function update(int $id, array $data): ?Usuario;

    public function delete(int $id): bool;

    public function findByRol(int $id_rol): Collection;

    public function findByEstado(string $estado): Collection;

    public function findByIdentificacion(string $identificacion): ?Usuario;

    public function findByCorreo(string $correo): ?Usuario;

    public function findByUsername(string $username): ?Usuario;

    public function findByUsernameOrEmail(string $login): ?Usuario;
}
