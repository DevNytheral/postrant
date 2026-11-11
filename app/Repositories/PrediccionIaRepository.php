<?php

namespace App\Repositories;

use App\Interfaces\PrediccionIaInterface;
use App\Models\PrediccionIa;

class PrediccionIaRepository extends BaseRepository implements PrediccionIaInterface
{
    public function __construct(PrediccionIa $prediccionIa)
    {
        parent::__construct($prediccionIa);
    }

    public function getByInsumo(int $id_insumo)
    {
        return $this->model->where('id_insumo', $id_insumo)->get();
    }

    public function getByNivelRiesgo(string $nivel_riesgo)
    {
        return $this->model->where('nivel_riesgo', $nivel_riesgo)->get();
    }

    public function getByEstado(string $estado)
    {
        return $this->model->where('estado', $estado)->get();
    }

    public function getByHorizonteDias(int $horizonte_dias)
    {
        return $this->model->where('horizonte_dias', $horizonte_dias)->get();
    }
}
