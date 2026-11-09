<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Interfaces\CategoriaInterface;
class CategoriaController
{
    public function __construct(
        private readonly CategoriaInterface $categoriaService
    ) {
    }

    /**
     * GET /categorias
     * Filtros opcionales: ?activa=1 | ?per_page=15
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->boolean('activa')) {
            $categorias = $this->categoriaService->listarActivas();
        } else {
            $categorias = $this->categoriaService->listarPaginado(
                $request->integer('per_page', 10)
            );
        }
        return CategoriaResource::collection($categorias);
    }

    /** GET /categorias/{categoria} */
    public function show(Categoria $categoria): CategoriaResource
    {
        return new CategoriaResource(
            $this->categoriaService->obtenerPorId($categoria->id_categoria)
        );
    }

    /** POST /categorias */
    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        $categoria = $this->categoriaService->crear($request->validated());

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(201);
    }

    /** PUT|PATCH /categorias/{categoria} */
    public function update(UpdateCategoriaRequest $request, Categoria $categoria): CategoriaResource
    {
        $categoria = $this->categoriaService->actualizar($categoria, $request->validated());

        return new CategoriaResource($categoria);
    }

    /** DELETE /categorias/{categoria} */
    public function destroy(Categoria $categoria): JsonResponse
    {
        $this->categoriaService->eliminar($categoria);

        return response()->json(null, 204);
    }

    /** PATCH /categorias/{categoria}/estado */
    public function cambiarEstado(Categoria $categoria): CategoriaResource
    {
        $categoria = $this->categoriaService->cambiarEstado($categoria);

        return new CategoriaResource($categoria);
    }
}