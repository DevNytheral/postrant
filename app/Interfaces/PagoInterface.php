<?php

namespace App\Interfaces;

interface PagoInterface extends BaseInterface
{
    public function findByPedido(int $idPedido);

    public function findByComprobante(string $comprobante);

    public function generateConsecutivo(): string;
}
