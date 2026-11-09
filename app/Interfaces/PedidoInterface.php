<?php

namespace App\Interfaces;

interface PedidoInterface extends BaseInterface
{
    public function findByCodigo(string $codigo);

    public function findByMesa(int $idMesa);

    public function findByEstado(string $estado);

    public function recalculateTotals(int $id);
}
