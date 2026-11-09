<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CategoriaService;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;

//actualizar/

class CategoriaController
{
    public function __construct(private CategoriaService $categoriaService)
    {
    }

    // Traer todos los registros
    public function index()
    {
        $registros = $this->categoriaService->getAll();

        return response()->json([
            'message' => 'Se listaron las categorías correctamente',
            'data' => $registros
        ], 200);
    }

    // Crear un registro
    public function store(StoreCategoriaRequest $request)
    {
        $registroCategoria = $this->categoriaService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'La categoría se creó correctamente',
            'datosRegistrados' => $registroCategoria
        ], 201);
    }

    // Traer un registro por ID
    public function show(string $id)
    {
        $registro = $this->categoriaService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró la categoría con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'Se encontró la categoría correctamente',
            'data' => $registro
        ], 200);
    }

    // Actualizar un registro
    public function update(UpdateCategoriaRequest $request, string $id)
    {
        $registroActualizado = $this->categoriaService->update(
            $id,
            $request->validated()
        );

        if (!$registroActualizado) {
            return response()->json([
                'message' => 'No se encontró la categoría con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'La categoría se actualizó correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    // Eliminar un registro
    public function destroy(string $id)
    {
        $validar = $this->categoriaService->delete($id);

        if (!$validar) {
            return response()->json([
                'message' => 'No se encontró la categoría con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'La categoría se eliminó correctamente'
        ], 200);
    }

    // Buscar categoría por nombre
    public function findByName(string $nombre_categoria)
    {
        $registros = $this->categoriaService->findByName($nombre_categoria);

        return response()->json([
            'message' => 'Se buscaron las categorías por nombre correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar categorías por estado
    public function findByState(bool $activa)
    {
        $registros = $this->categoriaService->findByState($activa);

        return response()->json([
            'message' => 'Se buscaron las categorías por estado correctamente',
            'data' => $registros
        ], 200);
    }
}
