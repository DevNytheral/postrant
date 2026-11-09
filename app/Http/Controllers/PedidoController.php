<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestPedido;
use App\Services\PedidoService;

class PedidoController extends Controller
{
    public function __construct(private PedidoService $pedidoService) {}

    // Traer todos los pedidos
    public function index()
    {
        $registros = $this->pedidoService->getAll();

        return response()->json([
            'message' => 'Se listaron los pedidos correctamente',
            'data' => $registros,
        ], 200);
    }

    // Crear / abrir un pedido
    public function store(RequestPedido $request)
    {
        $pedido = $this->pedidoService->create($request->validated());

        if (! $pedido) {
            return response()->json([
                'message' => 'No se pudo crear el pedido.',
            ], 422);
        }

        return response()->json([
            'message' => 'El pedido se creó correctamente',
            'datosRegistrados' => $pedido,
        ], 201);
    }

    // Traer un pedido por id
    public function show(string $id)
    {
        $registro = $this->pedidoService->getById((int) $id);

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

    // Actualizar un pedido
    public function update(RequestPedido $request, string $id)
    {
        $registroActualizado = $this->pedidoService->update((int) $id, $request->validated());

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

    // Eliminar un pedido
    public function destroy(string $id)
    {
        $validar = $this->pedidoService->delete((int) $id);

        if (! $validar) {
            return response()->json([
                'message' => 'no se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El pedido se eliminó correctamente',
        ], 200);
    }

    // Buscar pedido por código
    public function findByCodigo(string $codigo)
    {
        $registro = $this->pedidoService->findByCodigo($codigo);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró el pedido con ese código',
            ], 404);
        }

        return response()->json([
            'message' => 'Se encontró el pedido correctamente',
            'data' => $registro,
        ], 200);
    }

    // Buscar pedido activo por mesa
    public function findByMesa(string $idMesa)
    {
        $registro = $this->pedidoService->findByMesa((int) $idMesa);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró pedido activo para la mesa indicada',
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el pedido activo de la mesa correctamente',
            'data' => $registro,
        ], 200);
    }

    // Buscar pedidos por estado
    public function findByEstado(string $estado)
    {
        $registros = $this->pedidoService->findByEstado($estado);

        return response()->json([
            'message' => 'Se listaron los pedidos por estado correctamente',
            'data' => $registros,
        ], 200);
    }

    // Solicitar cuenta del pedido (abierto -> en_cuenta)
    public function solicitarCuenta(string $id)
    {
        $pedido = $this->pedidoService->solicitarCuenta((int) $id);

        if (! $pedido) {
            return response()->json([
                'message' => 'No fue posible solicitar la cuenta para este pedido',
            ], 422);
        }

        return response()->json([
            'message' => 'Cuenta solicitada correctamente',
            'data' => $pedido,
        ], 200);
    }

    // Cancelar pedido
    public function cancelar(string $id)
    {
        $pedido = $this->pedidoService->cancelar((int) $id);

        if (! $pedido) {
            return response()->json([
                'message' => 'No fue posible cancelar el pedido',
            ], 422);
        }

        return response()->json([
            'message' => 'El pedido fue cancelado correctamente',
            'data' => $pedido,
        ], 200);
    }
}
