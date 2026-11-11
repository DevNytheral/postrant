<?php

namespace App\Services;

use App\Interfaces\CompraInterface;

class CompraService
{
    protected CompraInterface $compraRepository;

    public function __construct(CompraInterface $compraRepository)
    {
        $this->compraRepository = $compraRepository;
    }

    public function getAll()
    {
        return $this->compraRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->compraRepository->getById($id);
    }

    public function create(array $data)
    {
        if (isset($data['total']) && ! isset($data['total_compra'])) {
            $data['total_compra'] = $data['total'];
        }
        $data['total_compra'] = $data['total_compra'] ?? 0.00;
        $data['fecha_compra'] = $data['fecha_compra'] ?? now();

        return $this->compraRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        if (isset($data['total']) && ! isset($data['total_compra'])) {
            $data['total_compra'] = $data['total'];
        }

        return $this->compraRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->compraRepository->delete($id);
    }

    public function getByProveedor(int $id_proveedor)
    {
        return $this->compraRepository->getByProveedor($id_proveedor);
    }

    public function getByEmpleado(int $id_empleado)
    {
        return $this->compraRepository->getByEmpleado($id_empleado);
    }

    public function getByFecha(string $fecha_compra)
    {
        return $this->compraRepository->getByFecha($fecha_compra);
    }

    public function findByNumeroFactura(string $numero_factura_proveedor)
    {
        return $this->compraRepository->findByNumeroFactura($numero_factura_proveedor);
    }
}
