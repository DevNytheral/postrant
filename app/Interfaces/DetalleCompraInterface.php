<?php

namespace App\Interfaces;

interface DetalleCompraInterface extends BaseInterface
{
    public function getByCompra(int $id_compra);

    public function getByInsumo(int $id_insumo);
}
