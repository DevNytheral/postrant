<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoInsumoRequest;
use App\Http\Requests\UpdateProductoInsumoRequest;
use App\Http\Resources\ProductoInsumosResource;
use App\Interfaces\Productos_InsumosInterface;
use App\Models\ProductoInsumo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

class ProductoInsumosController
{
    public function __construct(
        private readonly Productos_InsumosInterface $recetaService
    ) {
    }

    /**
     * GET /producto-insumos
     * Filtros opcionales: ?id_producto=1 (receta de un producto) | ?id_insumo=3 (productos que usan un insumo)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->filled('id_producto')) {
            $recetas = $this->recetaService->listarPorProducto(
                $request->integer('id_producto')
            );
        } elseif ($request->filled('id_insumo')) {
            $recetas = $this->recetaService->listarPorInsumo(
                $request->integer('id_insumo')
            );
        } else {
            $recetas = $this->recetaService->listar();
        }

        return ProductoInsumosResource::collection($recetas);
    }

    /** GET /producto-insumos/{productoInsumo} */
    public function show(ProductoInsumo $productoInsumo): ProductoInsumosResource
    {
        return new ProductoInsumosResource(
            $this->recetaService->obtenerPorId($productoInsumo->id_producto_insumo)
        );
    }

    /** POST /producto-insumos */
    public function store(StoreProductoInsumoRequest $request): JsonResponse
    {
        try {
            $productoInsumo = $this->recetaService->crear($request->validated());
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return (new ProductoInsumosResource($productoInsumo->load(['producto', 'insumo'])))
            ->response()
            ->setStatusCode(201);
    }

    /** PUT|PATCH /producto-insumos/{productoInsumo} */
    public function update(UpdateProductoInsumoRequest $request, ProductoInsumo $productoInsumo): ProductoInsumosResource|JsonResponse
    {
        try {
            $productoInsumo = $this->recetaService->actualizar($productoInsumo, $request->validated());
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new ProductoInsumosResource($productoInsumo->load(['producto', 'insumo']));
    }

    /** DELETE /producto-insumos/{productoInsumo} */
    public function destroy(ProductoInsumo $productoInsumo): JsonResponse
    {
        $this->recetaService->eliminar($productoInsumo);

        return response()->json(null, 204);
    }
}