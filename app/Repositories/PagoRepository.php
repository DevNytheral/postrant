<?php

namespace App\Repositories;

use App\Interfaces\PagoInterface;
use App\Models\Pago;

class PagoRepository extends BaseRepository implements PagoInterface
{
    public function __construct(Pago $pago)
    {
        parent::__construct($pago);
    }

    public function findByPedido(int $idPedido)
    {
        return $this->model->where('pedido_id', $idPedido)->first();
    }

    public function findByComprobante(string $comprobante)
    {
        return $this->model->where('numero_comprobante', $comprobante)->first();
    }

    public function generateConsecutivo(): string
    {
        $ultimoPago = $this->model->latest('id')->first();
        $siguiente = $ultimoPago ? ($ultimoPago->id + 1) : 1;

        return sprintf('TICK-%05d', $siguiente);
    }
}
