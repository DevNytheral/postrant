<?php

namespace App\Interfaces;

interface ProveedorInterface extends BaseInterface
{
    public function getByEstado(string $estado);

    public function findByNit(string $nit);

    public function findByRazonSocial(string $razon_social);

    public function findByCorreo(string $correo);
}
