<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestRol;
use App\Services\RolService;
use Illuminate\Http\JsonResponse;

class RolController extends Controller
{
    public function __construct(private RolService $rolService) {}

    public function index(): JsonResponse
    {
        $registros = $this->rolService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los roles correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestRol $request): JsonResponse
    {
        $registro = $this->rolService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'El rol se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->rolService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el rol con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el rol correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestRol $request, string $id): JsonResponse
    {
        $registroActualizado = $this->rolService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el rol con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El rol se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->rolService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el rol con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El rol se eliminó correctamente',
        ], 200);
    }

    public function findByName(string $nombre_rol): JsonResponse
    {
        $registros = $this->rolService->findByName($nombre_rol);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los roles por nombre correctamente',
            'data' => $registros,
        ], 200);
    }
}
