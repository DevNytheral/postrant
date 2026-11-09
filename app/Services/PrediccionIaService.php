<?php

namespace App\Services;

use App\Interfaces\PrediccionIaInterface;

class PrediccionIaService
{
    protected PrediccionIaInterface $prediccionIaRepository;

    public function __construct(PrediccionIaInterface $prediccionIaRepository)
    {
        $this->prediccionIaRepository = $prediccionIaRepository;
    }

    public function getAll()
    {
        return $this->prediccionIaRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->prediccionIaRepository->getById($id);
    }

    public function create(array $data)
    {
        if (isset($data['cantidad_sugerida']) && ! isset($data['stock_recomendado'])) {
            $data['stock_recomendado'] = $data['cantidad_sugerida'];
        }
        $data['stock_recomendado'] = $data['stock_recomendado'] ?? 0.00;
        $data['consumo_estimado'] = $data['consumo_estimado'] ?? 0.00;
        $data['fecha_generacion'] = $data['fecha_generacion'] ?? now();
        $data['horizonte_dias'] = $data['horizonte_dias'] ?? 7;
        $data['nivel_riesgo'] = $data['nivel_riesgo'] ?? 'bajo';
        $data['estado'] = $data['estado'] ?? 'pendiente';

        return $this->prediccionIaRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        if (isset($data['cantidad_sugerida']) && ! isset($data['stock_recomendado'])) {
            $data['stock_recomendado'] = $data['cantidad_sugerida'];
        }

        return $this->prediccionIaRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->prediccionIaRepository->delete($id);
    }

    public function getByInsumo(int $id_insumo)
    {
        return $this->prediccionIaRepository->getByInsumo($id_insumo);
    }

    public function getByNivelRiesgo(string $nivel_riesgo)
    {
        return $this->prediccionIaRepository->getByNivelRiesgo($nivel_riesgo);
    }

    public function getByEstado(string $estado)
    {
        return $this->prediccionIaRepository->getByEstado($estado);
    }

    public function getByHorizonteDias(int $horizonte_dias)
    {
        return $this->prediccionIaRepository->getByHorizonteDias($horizonte_dias);
    }
}
