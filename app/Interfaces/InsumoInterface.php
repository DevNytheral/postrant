<?php

namespace App\Interfaces;

interface InsumoInterface
{
    public function findByName(string $nombre_insumo);

    public function findByUnit(string $unidad_medida);

    public function findByStock(float $stock_actual);
}
