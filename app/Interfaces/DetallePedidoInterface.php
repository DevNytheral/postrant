<?php

namespace App\Interfaces;

interface DetallePedidoInterface extends BaseInterface
{
    public function findByPedido(int $idPedido);
}
