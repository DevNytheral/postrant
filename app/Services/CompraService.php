<?php

namespace App\Services;
use App\Interfaces\CompraInterface;

class CompraService
{
    protected CompraInterface $CompraRepository;

    public function __construct(CompraInterface $CompraRepository)
    {
        $this->CompraRepository = $CompraRepository;
    }

    public function getAll(){
        return $this->CompraRepository->getAll();
    }

    public function getById(int $id){
        return $this->CompraRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->CompraRepository->create($data);
    }

    public function update(int $id, array $data)
     {
        return $this->CompraRepository->update($id, $data);
     }

    public function delete(int $id)
    {
        return $this->CompraRepository->delete($id);
    }

    // Los servicios compra
    public function getByProveedor(int $id_proveedor)
    {
        return $this->CompraRepository->getByProveedor($id_proveedor);
    }

    public function getByEmpleado(int $id_empleado)
    {
        return $this->CompraRepository->getByEmpleado($id_empleado);
    }

    public function getByFecha(string $fecha_compra)
    {
        return $this->CompraRepository->getByFecha($fecha_compra);
    }

    public function findByNumeroFactura(string $numero_factura_proveedor)
    {
        return $this->CompraRepository->findByNumeroFactura($numero_factura_proveedor);
    }
}