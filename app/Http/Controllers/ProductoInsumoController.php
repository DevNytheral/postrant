<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestProductoInsumo;
use App\Services\ProductoInsumoService;
use Illuminate\Http\JsonResponse;

class ProductoInsumoController extends Controller
{
    public function __construct(private ProductoInsumoService $productoInsumoService) {}

    public function index(): JsonResponse
    {
        $registros = $this->productoInsumoService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron las recetas correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestProductoInsumo $request): JsonResponse
    {
        $registro = $this->productoInsumoService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'La receta se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->productoInsumoService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la receta con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró la receta correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestProductoInsumo $request, string $id): JsonResponse
    {
        $registroActualizado = $this->productoInsumoService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la receta con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'La receta se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->productoInsumoService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la receta con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'La receta se eliminó correctamente',
        ], 200);
    }

    public function findByProduct(int $id_producto): JsonResponse
    {
        $registros = $this->productoInsumoService->findByProduct($id_producto);

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los insumos del producto correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findBySupply(int $id_insumo): JsonResponse
    {
        $registros = $this->productoInsumoService->findBySupply($id_insumo);

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los productos del insumo correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByQuantity(float $cantidad_requerida): JsonResponse
    {
        $registros = $this->productoInsumoService->findByQuantity($cantidad_requerida);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron las recetas por cantidad correctamente',
            'data' => $registros,
        ], 200);
    }
}
