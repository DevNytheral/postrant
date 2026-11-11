<?php

namespace App\Interfaces;

use App\Models\Mesa;
use Illuminate\Database\Eloquent\Collection;

interface MesaInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Mesa;

    public function create(array $data): Mesa;

    public function update(int $id, array $data): ?Mesa;

    public function delete(int $id): bool;

    public function findByNumero(string $numero_mesa): ?Mesa;

    public function findByEstado(string $estado): Collection;

    public function findByUbicacion(string $ubicacion): Collection;

    public function getMesasActivas(): Collection;
}
