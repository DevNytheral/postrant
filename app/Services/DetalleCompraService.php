<?php

namespace App\Services;
use App\Interfaces\DetalleCompraInterface;

class DetalleCompraService
{
    protected DetalleCompraInterface $DetalleCompraRepository;

    public function __construct(DetalleCompraInterface $DetalleCompraRepository)
    {
        $this->DetalleCompraRepository = $DetalleCompraRepository;
    }

    public function getAll(){
        return $this->DetalleCompraRepository->getAll();
    }

    public function getById(int $id){
        return $this->DetalleCompraRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->DetalleCompraRepository->create($data);
    }

    public function update(int $id, array $data)
     {
        return $this->DetalleCompraRepository->update($id, $data);
     }

    public function delete(int $id)
    {
        return $this->DetalleCompraRepository->delete($id);
    }

    // Los servicios detalle compra
    public function getByCompra(int $id_compra)
    {
        return $this->DetalleCompraRepository->getByCompra($id_compra);
    }

    public function getByInsumo(int $id_insumo)
    {
        return $this->DetalleCompraRepository->getByInsumo($id_insumo);
    }
}