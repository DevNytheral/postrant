<?php

namespace App\Repositories;

use App\Interfaces\ProveedorInterface;
use App\Models\Proveedor;

class ProveedorRepository extends BaseRepository implements ProveedorInterface
{
    public function __construct(Proveedor $proveedor)
    {
        parent::__construct($proveedor);
    }

    public function getByEstado(string $estado)
    {
        return $this->model->where('estado', $estado)->get();
    }

    public function findByNit(string $nit)
    {
        return $this->model->where('nit', $nit)->first();
    }

    public function findByRazonSocial(string $razon_social)
    {
        // Usamos LIKE para búsquedas parciales (ej. buscar "Lacteos" y que traiga "Lacteos del Valle")
        return $this->model->where('razon_social', 'LIKE', '%' . $razon_social . '%')->get();
    }

    public function findByCorreo(string $correo)
    {
        return $this->model->where('correo', $correo)->first();
    }
}