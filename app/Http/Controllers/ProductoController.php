<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestProducto;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    public function __construct(private ProductoService $productoService) {}

    public function index(): JsonResponse
    {
        $registros = $this->productoService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los productos correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestProducto $request): JsonResponse
    {
        $registro = $this->productoService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'El producto se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->productoService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el producto con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el producto correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestProducto $request, string $id): JsonResponse
    {
        $registroActualizado = $this->productoService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el producto con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El producto se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->productoService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el producto con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El producto se eliminó correctamente',
        ], 200);
    }

    public function findByName(string $nombre_producto): JsonResponse
    {
        $registros = $this->productoService->findByName($nombre_producto);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los productos por nombre correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByCategory(int $id_categoria): JsonResponse
    {
        $registros = $this->productoService->findByCategory($id_categoria);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los productos por categoría correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByState(string $disponible): JsonResponse
    {
        $estado = filter_var($disponible, FILTER_VALIDATE_BOOLEAN);
        $registros = $this->productoService->findByState($estado);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los productos por disponibilidad correctamente',
            'data' => $registros,
        ], 200);
    }
}
