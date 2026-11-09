<?php

namespace App\Interfaces;

interface CategoriaInterface
{
    public function findByName(string $nombre_categoria);

    public function findByState(bool $activa);
}
