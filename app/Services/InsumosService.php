<?php

namespace App\Services;

use App\Interfaces\InsumosInterface;
use App\Models\Insumo;
use App\Repositories\InsumoRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InsumosService implements InsumosInterface
{
    public function __construct(
        private readonly InsumoRepository $insumos
    ) {
    }

    public function listarPaginado(int $porPagina = 10): LengthAwarePaginator
    {
        return $this->insumos->paginar($porPagina);
    }

    public function listarConStockBajo(): Collection
    {
        return $this->insumos->conStockBajo();
    }

    public function obtenerPorId(int $id): Insumo
    {
        return $this->insumos->encontrar($id);
    }

    public function crear(array $data): Insumo
    {
        return $this->insumos->crear($data);
    }

    public function actualizar(Insumo $insumo, array $data): Insumo
    {
        return $this->insumos->actualizar($insumo, $data);
    }

    public function eliminar(Insumo $insumo): bool
    {
        return $this->insumos->eliminar($insumo);
    }

    public function ajustarStock(Insumo $insumo, float $cantidad): Insumo
    {
        return DB::transaction(function () use ($insumo, $cantidad) {
            $insumo = $this->insumos->encontrarConBloqueo($insumo->id_insumo);

            $nuevoStock = round((float) $insumo->stock_actual + $cantidad, 3);

            if ($nuevoStock < 0) {
                throw new InvalidArgumentException('El stock no puede quedar negativo.');
            }

            return $this->insumos->actualizar($insumo, ['stock_actual' => $nuevoStock]);
        });
    }

    public function actualizarCostoPromedio(
        Insumo $insumo,
        float $cantidadComprada,
        float $costoUnitarioCompra
    ): Insumo {
        if ($cantidadComprada <= 0) {
            throw new InvalidArgumentException('La cantidad comprada debe ser mayor que cero.');
        }

        if ($costoUnitarioCompra < 0) {
            throw new InvalidArgumentException('El costo unitario no puede ser negativo.');
        }

        return DB::transaction(function () use ($insumo, $cantidadComprada, $costoUnitarioCompra) {
            $insumo = $this->insumos->encontrarConBloqueo($insumo->id_insumo);

            $stockActual = (float) $insumo->stock_actual;
            $costoActual = (float) $insumo->costo_unitario_promedio;
            $stockTotal  = $stockActual + $cantidadComprada;

            $nuevoCosto = (($stockActual * $costoActual) + ($cantidadComprada * $costoUnitarioCompra)) / $stockTotal;

            return $this->insumos->actualizar($insumo, [
                'stock_actual'            => round($stockTotal, 3),
                'costo_unitario_promedio' => round($nuevoCosto, 2),
            ]);
        });
    }
}