<?php

namespace App\Http\Controllers;

use App\Services\InsumoService;
use App\Http\Requests\StoreInsumoRequest;
use App\Http\Requests\UpdateInsumoRequest;

class InsumoController
{
    public function __construct(private InsumoService $insumoService)
    {
    }

    // Traer todos los registros
    public function index()
    {
        $registros = $this->insumoService->getAll();

        return response()->json([
            'message' => 'Se listaron los insumos correctamente',
            'data' => $registros
        ], 200);
    }

    // Crear un registro
    public function store(StoreInsumoRequest $request)
    {
        $registroInsumo = $this->insumoService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'El insumo se creó correctamente',
            'datosRegistrados' => $registroInsumo
        ], 201);
    }

    // Traer un registro por ID
    public function show(string $id)
    {
        $registro = $this->insumoService->getById((int) $id);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró el insumo con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'Se encontró el insumo correctamente',
            'data' => $registro
        ], 200);
    }

    // Actualizar un registro
    public function update(UpdateInsumoRequest $request, string $id)
    {
        $registroActualizado = $this->insumoService->update(
            (int) $id,
            $request->validated()
        );

        if (!$registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el insumo con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'El insumo se actualizó correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    // Eliminar un registro
    public function destroy(string $id)
    {
        $validar = $this->insumoService->delete((int) $id);

        if (!$validar) {
            return response()->json([
                'message' => 'No se encontró el insumo con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'El insumo se eliminó correctamente'
        ], 200);
    }

    // Buscar por nombre
    public function findByName(string $nombre_insumo)
    {
        $registros = $this->insumoService->findByName($nombre_insumo);

        return response()->json([
            'message' => 'Se buscaron los insumos por nombre correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar por unidad de medida
    public function findByUnit(string $unidad_medida)
    {
        $registros = $this->insumoService->findByUnit($unidad_medida);

        return response()->json([
            'message' => 'Se buscaron los insumos por unidad de medida correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar por stock actual
    public function findByStock(float $stock_actual)
    {
        $registros = $this->insumoService->findByStock($stock_actual);

        return response()->json([
            'message' => 'Se buscaron los insumos por stock correctamente',
            'data' => $registros
        ], 200);
    }
}
