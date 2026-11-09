<?php

namespace App\Interfaces;

interface PrediccionIaInterface extends BaseInterface
{
    public function getByInsumo(int $id_insumo);

    public function getByNivelRiesgo(string $nivel_riesgo);

    public function getByEstado(string $estado);

    public function getByHorizonteDias(int $horizonte_dias);
}
