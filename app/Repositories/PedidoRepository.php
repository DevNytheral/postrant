<?php

namespace App\Repositories;

use App\Interfaces\PedidoInterface;
use App\Models\Pedido;

class PedidoRepository extends BaseRepository implements PedidoInterface
{
    public function __construct(Pedido $pedido)
    {
        parent::__construct($pedido);
    }

    public function findByCodigo(string $codigo)
    {
        return $this->model->where('codigo', $codigo)->first();
    }

    public function findByMesa(int $idMesa)
    {
        return $this->model->where('mesa_id', $idMesa)
            ->whereIn('estado', ['abierto', 'en_cuenta'])
            ->latest('id')
            ->first();
    }

    public function findByEstado(string $estado)
    {
        return $this->model->where('estado', $estado)
            ->latest('id')
            ->get();
    }

    public function recalculateTotals(int $id)
    {
        $pedido = $this->getById($id);
        if (! $pedido) {
            return null;
        }

        $subtotal = $pedido->detalles()
            ->where('estado', '!=', 'cancelado')
            ->sum('subtotal');

        $pedido->update([
            'subtotal' => $subtotal,
            'total' => $subtotal,
        ]);

        return $pedido->fresh(['detalles', 'pago']);
    }
}
