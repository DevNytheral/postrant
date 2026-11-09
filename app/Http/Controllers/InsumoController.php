<?php

namespace App\Http\Controllers;

use App\Http\Requests\AjustarStockInsumosRequest;
use App\Http\Requests\RegistrarCompraInsumoRequest;
use App\Http\Requests\StoreInsumoRequest;
use App\Http\Requests\UpdateInsumoRequest;
use App\Http\Resources\InsumoResource;
use App\Interfaces\InsumosInterface;
use App\Models\Insumo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

class InsumoController
{
    public function __construct(
        private readonly InsumosInterface $insumoService
    ) {
    }

    /**
     * GET /insumos
     * Filtros opcionales: ?stock_bajo=1 | ?per_page=15
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->boolean('stock_bajo')) {
            $insumos = $this->insumoService->listarConStockBajo();
        } else {
            $insumos = $this->insumoService->listarPaginado(
                $request->integer('per_page', 10)
            );
        }

        return InsumoResource::collection($insumos);
    }

    /** GET /insumos/{insumo} */
    public function show(Insumo $insumo): InsumoResource
    {
        return new InsumoResource(
            $this->insumoService->obtenerPorId($insumo->id_insumo)
        );
    }

    /** POST /insumos */
    public function store(StoreInsumoRequest $request): JsonResponse
    {
        $insumo = $this->insumoService->crear($request->validated());

        return (new InsumoResource($insumo))
            ->response()
            ->setStatusCode(201);
    }

    /** PUT|PATCH /insumos/{insumo} */
    public function update(UpdateInsumoRequest $request, Insumo $insumo): InsumoResource
    {
        $insumo = $this->insumoService->actualizar($insumo, $request->validated());

        return new InsumoResource($insumo);
    }

    /** DELETE /insumos/{insumo} */
    public function destroy(Insumo $insumo): JsonResponse
    {
        $this->insumoService->eliminar($insumo);

        return response()->json(null, 204);
    }

    /** PATCH /insumos/{insumo}/stock */
    public function ajustarStock(AjustarStockInsumosRequest $request, Insumo $insumo): InsumoResource|JsonResponse
    {
        try {
            $insumo = $this->insumoService->ajustarStock(
                $insumo,
                (float) $request->validated('cantidad')
            );
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new InsumoResource($insumo);
    }

    /** POST /insumos/{insumo}/compras */
    public function registrarCompra(RegistrarCompraInsumoRequest $request, Insumo $insumo): InsumoResource|JsonResponse
    {
        try {
            $insumo = $this->insumoService->actualizarCostoPromedio(
                $insumo,
                (float) $request->validated('cantidad_comprada'),
                (float) $request->validated('costo_unitario_compra')
            );
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new InsumoResource($insumo);
    }
}