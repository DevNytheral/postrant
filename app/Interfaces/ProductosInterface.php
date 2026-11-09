<?php

namespace App\Interfaces;

interface ProductosInterface
{
    public function findByName(string $nombre_producto);

    public function findByCategory(int $id_categoria);

    public function findByState(bool $disponible);
}
