<?php

namespace App\Http\Controllers;

use App\Services\ProductoInsumoService;
use App\Http\Requests\StoreProductoInsumoRequest;
use App\Http\Requests\UpdateProductoInsumoRequest;

class ProductoInsumoController
{
    public function __construct(private ProductoInsumoService $productoInsumoService)
    {
    }

    // Traer todos los registros
    public function index()
    {
        $registros = $this->productoInsumoService->getAll();

        return response()->json([
            'message' => 'Se listaron las recetas correctamente',
            'data' => $registros
        ], 200);
    }

    // Crear un registro
    public function store(StoreProductoInsumoRequest $request)
    {
        $registro = $this->productoInsumoService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'La receta se creó correctamente',
            'datosRegistrados' => $registro
        ], 201);
    }

    // Traer un registro por ID
    public function show(string $id)
    {
        $registro = $this->productoInsumoService->getById((int) $id);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró la receta con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'Se encontró la receta correctamente',
            'data' => $registro
        ], 200);
    }

    // Actualizar un registro
    public function update(UpdateProductoInsumoRequest $request, string $id)
    {
        $registroActualizado = $this->productoInsumoService->update(
            (int) $id,
            $request->validated()
        );

        if (!$registroActualizado) {
            return response()->json([
                'message' => 'No se encontró la receta con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'La receta se actualizó correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    // Eliminar un registro
    public function destroy(string $id)
    {
        $validar = $this->productoInsumoService->delete((int) $id);

        if (!$validar) {
            return response()->json([
                'message' => 'No se encontró la receta con ese ID'
            ], 404);
        }

        return response()->json([
            'message' => 'La receta se eliminó correctamente'
        ], 200);
    }

    // Buscar por producto
    public function findByProduct(int $id_producto)
    {
        $registros = $this->productoInsumoService->findByProduct($id_producto);

        return response()->json([
            'message' => 'Se listaron los insumos del producto correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar por insumo
    public function findBySupply(int $id_insumo)
    {
        $registros = $this->productoInsumoService->findBySupply($id_insumo);

        return response()->json([
            'message' => 'Se listaron los productos del insumo correctamente',
            'data' => $registros
        ], 200);
    }

    // Buscar por cantidad requerida
    public function findByQuantity(float $cantidad_requerida)
    {
        $registros = $this->productoInsumoService->findByQuantity($cantidad_requerida);

        return response()->json([
            'message' => 'Se buscaron las recetas por cantidad correctamente',
            'data' => $registros
        ], 200);
    }
}
