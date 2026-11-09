<?php

namespace App\Interfaces;

use App\Models\Insumo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface InsumosInterface
{
    public function listarPaginado(int $porPagina = 10): LengthAwarePaginator;

    /** Insumos cuyo stock_actual <= stock_minimo (alerta de reabastecimiento). */
    public function listarConStockBajo(): Collection;

    /** @throws \Illuminate\Database\Eloquent\ModelNotFoundException */
    public function obtenerPorId(int $id): Insumo;

    public function crear(array $data): Insumo;

    public function actualizar(Insumo $insumo, array $data): Insumo;

    public function eliminar(Insumo $insumo): bool;

    /**
     * Suma (+) o resta (-) cantidad al stock_actual.
     *
     * @throws \InvalidArgumentException si el stock resultante sería negativo.
     */
    public function ajustarStock(Insumo $insumo, float $cantidad): Insumo;

    /**
     * Recalcula el costo promedio ponderado al ingresar una compra.
     *
     * @throws \InvalidArgumentException si la cantidad o el costo no son válidos.
     */
    public function actualizarCostoPromedio(
        Insumo $insumo,
        float $cantidadComprada,
        float $costoUnitarioCompra
    ): Insumo;
}