<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\RequestCategoria;
use App\Services\CategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class CategoriaController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index'       => 'categorias.read',
            'show'        => 'categorias.read',
            'findByName'  => 'categorias.read',
            'findByState' => 'categorias.read',
            'store'       => 'categorias.create',
            'update'      => 'categorias.update',
            'destroy'     => 'categorias.delete',
        ];
    }

    public function __construct(private CategoriaService $categoriaService) {}

    public function index(): JsonResponse
    {
        $registros = $this->categoriaService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron las categorías correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestCategoria $request): JsonResponse
    {
        $registro = $this->categoriaService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'La categoría se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->categoriaService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la categoría con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró la categoría correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestCategoria $request, string $id): JsonResponse
    {
        $registroActualizado = $this->categoriaService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la categoría con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'La categoría se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->categoriaService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la categoría con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'La categoría se eliminó correctamente',
        ], 200);
    }

    public function findByName(string $nombre_categoria): JsonResponse
    {
        $registros = $this->categoriaService->findByName($nombre_categoria);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron las categorías por nombre correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByState(string $activa): JsonResponse
    {
        $estado = filter_var($activa, FILTER_VALIDATE_BOOLEAN);
        $registros = $this->categoriaService->findByState($estado);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron las categorías por estado correctamente',
            'data' => $registros,
        ], 200);
    }
}
