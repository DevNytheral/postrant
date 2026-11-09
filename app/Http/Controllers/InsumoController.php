<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestInsumo;
use App\Services\InsumoService;
use Illuminate\Http\JsonResponse;

class InsumoController extends Controller
{
    public function __construct(private InsumoService $insumoService) {}

    public function index(): JsonResponse
    {
        $registros = $this->insumoService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los insumos correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestInsumo $request): JsonResponse
    {
        $registro = $this->insumoService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'El insumo se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->insumoService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el insumo con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el insumo correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestInsumo $request, string $id): JsonResponse
    {
        $registroActualizado = $this->insumoService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el insumo con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El insumo se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->insumoService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el insumo con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El insumo se eliminó correctamente',
        ], 200);
    }

    public function findByName(string $nombre_insumo): JsonResponse
    {
        $registros = $this->insumoService->findByName($nombre_insumo);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los insumos por nombre correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByUnit(string $unidad_medida): JsonResponse
    {
        $registros = $this->insumoService->findByUnit($unidad_medida);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los insumos por unidad de medida correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByStock(float $stock_actual): JsonResponse
    {
        $registros = $this->insumoService->findByStock($stock_actual);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los insumos por stock correctamente',
            'data' => $registros,
        ], 200);
    }
}
