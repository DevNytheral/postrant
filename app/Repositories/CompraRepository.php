<?php

namespace App\Repositories;

use App\Interfaces\CompraInterface;
use App\Models\Compra;

class CompraRepository extends BaseRepository implements CompraInterface
{
    public function __construct(Compra $compra)
    {
        parent::__construct($compra);
    }

    public function getByProveedor(int $id_proveedor)
    {
        return $this->model->where('id_proveedor', $id_proveedor)->get();
    }

    public function getByEmpleado(int $id_empleado)
    {
        return $this->model->where('id_empleado', $id_empleado)->get();
    }

    public function findByNumeroFactura(string $numero_factura_proveedor)
    {
        return $this->model->where('numero_factura_proveedor', $numero_factura_proveedor)->first();
    }

    public function getByFecha(string $fecha_compra)
    {
        // Usamos whereDate para buscar todas las facturas de un día específico, ignorando las horas
        return $this->model->whereDate('fecha_compra', $fecha_compra)->get();
    }
}
