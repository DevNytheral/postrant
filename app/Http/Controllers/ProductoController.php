<?php

namespace App\Http\Controllers;

use App\Services\ProductosService;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController
{
    public function __construct(private ProductosService $productoService)
    {
    }

    // Traer todos los registros
    public function index()
    {
        $registros = $this->productoService->getAll();

        return response()->json([
            'message' => 'Se listaron los productos correctamente',
            'data' => $registros
        ], 200);
    }

    // Crear un registro
    public function store(StoreProductoRequest $request)
    {
        $registroProducto = $this->productoService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'El producto se creó correctamente',
            'datosRegistrados' => $registroProducto
        ], 201);
    }

    // Traer un registro por ID
    public function show(string $id)
    {
        $registro = $this->productoService->getById((int) $id);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró el producto con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'Se encontró el producto correctamente',
            'data' => $registro
        ], 200);
    }

    // Actualizar un registro
    public function update(UpdateProductoRequest $request, string $id)
    {
        $registroActualizado = $this->productoService->update(
            (int) $id,
            $request->validated()
        );

        if (!$registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el producto con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'El producto se actualizó correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    // Eliminar un registro
    public function destroy(string $id)
    {
        $validar = $this->productoService->delete((int) $id);

        if (!$validar) {
            return response()->json([
                'message' => 'No se encontró el producto con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'El producto se eliminó correctamente'
        ], 200);
    }

    // Buscar por nombre
    public function findByName(string $nombre_producto)
    {
        $registros = $this->productoService->findByName($nombre_producto);

        return response()->json([
            'message' => 'Se buscaron los productos por nombre correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar por categoría
    public function findByCategory(int $id_categoria)
    {
        $registros = $this->productoService->findByCategory($id_categoria);

        return response()->json([
            'message' => 'Se buscaron los productos por categoría correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar por disponibilidad
    public function findByState(string $disponible)
    {
        $estado = filter_var($disponible, FILTER_VALIDATE_BOOLEAN);

        $registros = $this->productoService->findByState($estado);

        return response()->json([
            'message' => 'Se buscaron los productos por disponibilidad correctamente',
            'data' => $registros
        ], 200);
    }
}
