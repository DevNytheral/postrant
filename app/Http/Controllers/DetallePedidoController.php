<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestDetallePedido;
use App\Services\DetallePedidoService;

class DetallePedidoController extends Controller
{
    public function __construct(private DetallePedidoService $detallePedidoService) {}

    // Traer todos los detalles
    public function index()
    {
        $registros = $this->detallePedidoService->getAll();

        return response()->json([
            'message' => 'Se listaron los detalles de pedidos correctamente',
            'data' => $registros,
        ], 200);
    }

    // Agregar un producto a una orden
    public function store(RequestDetallePedido $request)
    {
        $registro = $this->detallePedidoService->create($request->validated());

        if (! $registro) {
            return response()->json([
                'message' => 'No se pudo agregar el ítem al pedido',
            ], 422);
        }

        return response()->json([
            'message' => 'El ítem se agregó al pedido correctamente',
            'datosRegistrados' => $registro,
        ], 201);
    }

    // Traer un detalle por id
    public function show(string $id)
    {
        $registro = $this->detallePedidoService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'message' => 'no se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'se listó el registro correctamente',
            'data' => $registro,
        ], 200);
    }

    // Actualizar un detalle
    public function update(RequestDetallePedido $request, string $id)
    {
        $registroActualizado = $this->detallePedidoService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'message' => 'no se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'se actualizó el registro correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    // Eliminar un detalle
    public function destroy(string $id)
    {
        $validar = $this->detallePedidoService->delete((int) $id);

        if (! $validar) {
            return response()->json([
                'message' => 'no se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El ítem se eliminó correctamente',
        ], 200);
    }

    // Traer todos los ítems de un pedido específico
    public function findByPedido(string $idPedido)
    {
        $registros = $this->detallePedidoService->findByPedido((int) $idPedido);

        return response()->json([
            'message' => 'Se listaron los ítems del pedido correctamente',
            'data' => $registros,
        ], 200);
    }
}
