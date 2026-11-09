<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use App\Services\Contracts\ProductosInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductoController
{
    public function __construct(
        private readonly ProductosInterface $productoService
    ) {
    }

    /**
     * GET /productos
     * Filtros opcionales: ?id_categoria=1 | ?disponible=1 | ?per_page=15
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->filled('id_categoria')) {
            $productos = $this->productoService->listarPorCategoria(
                $request->integer('id_categoria')
            );
        } elseif ($request->boolean('disponible')) {
            $productos = $this->productoService->listarDisponibles();
        } else {
            $productos = $this->productoService->listarPaginado(
                $request->integer('per_page', 10)
            );
        }

        return ProductoResource::collection($productos);
    }

    /** GET /productos/{producto} */
    public function show(Producto $producto): ProductoResource
    {
        return new ProductoResource(
            $this->productoService->obtenerPorId($producto->id_producto)
        );
    }

    /** POST /productos */
    public function store(StoreProductoRequest $request): JsonResponse
    {
        $producto = $this->productoService->crear($request->validated());

        return (new ProductoResource($producto->load('categoria')))
            ->response()
            ->setStatusCode(201);
    }

    /** PUT|PATCH /productos/{producto} */
    public function update(UpdateProductoRequest $request, Producto $producto): ProductoResource
    {
        $producto = $this->productoService->actualizar($producto, $request->validated());

        return new ProductoResource($producto->load('categoria'));
    }

    /** DELETE /productos/{producto} */
    public function destroy(Producto $producto): JsonResponse
    {
        $this->productoService->eliminar($producto);

        return response()->json(null, 204);
    }

    /** PATCH /productos/{producto}/disponibilidad */
    public function cambiarDisponibilidad(Producto $producto): ProductoResource
    {
        $producto = $this->productoService->cambiarDisponibilidad($producto);

        return new ProductoResource($producto->load('categoria'));
    }
}