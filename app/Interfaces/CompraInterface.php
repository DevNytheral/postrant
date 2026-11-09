<?php

namespace App\Interfaces;

interface CompraInterface extends BaseInterface
{
    public function getByProveedor(int $id_proveedor);

    public function getByEmpleado(int $id_empleado);

    public function getByFecha(string $fecha_compra);

    public function findByNumeroFactura(string $numero_factura_proveedor);
}
