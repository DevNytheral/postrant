<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestMesa;
use App\Services\MesaService;
use Illuminate\Http\JsonResponse;

class MesaController extends Controller
{
    public function __construct(private MesaService $mesaService) {}

    public function index(): JsonResponse
    {
        $registros = $this->mesaService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron las mesas correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestMesa $request): JsonResponse
    {
        $registro = $this->mesaService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'La mesa se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->mesaService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la mesa con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró la mesa correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestMesa $request, string $id): JsonResponse
    {
        $registroActualizado = $this->mesaService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la mesa con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'La mesa se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->mesaService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la mesa con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'La mesa se eliminó correctamente',
        ], 200);
    }

    public function findByNumero(string $numero_mesa): JsonResponse
    {
        $registro = $this->mesaService->findByNumero($numero_mesa);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró la mesa con ese número',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró la mesa correctamente',
            'data' => $registro,
        ], 200);
    }

    public function findByEstado(string $estado): JsonResponse
    {
        $registros = $this->mesaService->findByEstado($estado);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron las mesas por estado correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByUbicacion(string $ubicacion): JsonResponse
    {
        $registros = $this->mesaService->findByUbicacion($ubicacion);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron las mesas por ubicación correctamente',
            'data' => $registros,
        ], 200);
    }

    public function mesasActivas(): JsonResponse
    {
        $registros = $this->mesaService->getMesasActivas();

        return response()->json([
            'status' => 200,
            'message' => 'Distribución de salón y mesas activas obtenida correctamente',
            'data' => $registros,
        ], 200);
    }
}
