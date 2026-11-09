<?php

namespace App\Repositories;

use App\Interfaces\DetalleCompraInterface;
use App\Models\DetalleCompra;

class DetalleCompraRepository extends BaseRepository implements DetalleCompraInterface
{
    public function __construct(DetalleCompra $detalleCompra)
    {
        parent::__construct($detalleCompra);
    }

    public function getByCompra(int $id_compra)
    {
        return $this->model->where('id_compra', $id_compra)->get();
    }

    public function getByInsumo(int $id_insumo)
    {
        return $this->model->where('id_insumo', $id_insumo)->get();
    }
}
