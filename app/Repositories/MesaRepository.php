<?php

namespace App\Repositories;

use App\Interfaces\MesaInterface;
use App\Models\Mesa;
use Illuminate\Database\Eloquent\Collection;

class MesaRepository implements MesaInterface
{
    public function getAll(): Collection
    {
        return Mesa::with('pedidoActivo')->get();
    }

    public function getById(int $id): ?Mesa
    {
        return Mesa::with('pedidoActivo')->find($id);
    }

    public function create(array $data): Mesa
    {
        return Mesa::create($data);
    }

    public function update(int $id, array $data): ?Mesa
    {
        $mesa = Mesa::find($id);

        if (! $mesa) {
            return null;
        }

        $mesa->update($data);

        return $mesa->fresh(['pedidoActivo']);
    }

    public function delete(int $id): bool
    {
        $mesa = Mesa::find($id);

        if (! $mesa) {
            return false;
        }

        return (bool) $mesa->delete();
    }

    public function findByNumero(string $numero_mesa): ?Mesa
    {
        return Mesa::with('pedidoActivo')
            ->where('numero_mesa', $numero_mesa)
            ->first();
    }

    public function findByEstado(string $estado): Collection
    {
        return Mesa::with('pedidoActivo')
            ->where('estado', $estado)
            ->get();
    }

    public function findByUbicacion(string $ubicacion): Collection
    {
        return Mesa::with('pedidoActivo')
            ->where('ubicacion', $ubicacion)
            ->get();
    }

    public function getMesasActivas(): Collection
    {
        return Mesa::with(['pedidoActivo.mesero', 'pedidoActivo.detalles'])
            ->orderBy('numero_mesa')
            ->get();
    }
}
