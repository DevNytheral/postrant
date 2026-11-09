<?php

namespace App\Repositories;

use App\Interfaces\DetallePedidoInterface;
use App\Models\DetallePedido;

class DetallePedidoRepository extends BaseRepository implements DetallePedidoInterface
{
    public function __construct(DetallePedido $detallePedido)
    {
        parent::__construct($detallePedido);
    }

    public function findByPedido(int $idPedido)
    {
        return $this->model->where('pedido_id', $idPedido)->get();
    }
}
