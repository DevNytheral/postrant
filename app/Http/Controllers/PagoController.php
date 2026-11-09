<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestPago;
use App\Services\PagoService;

class PagoController extends Controller
{
    public function __construct(private PagoService $pagoService) {}

    // Traer todos los pagos
    public function index()
    {
        $registros = $this->pagoService->getAll();

        return response()->json([
            'message' => 'Se listaron los pagos correctamente',
            'data' => $registros,
        ], 200);
    }

    // Registrar / liquidar un pago
    public function store(RequestPago $request)
    {
        $registro = $this->pagoService->create($request->validated());

        if (! $registro) {
            return response()->json([
                'message' => 'No se pudo procesar el pago. Verifique que el pedido exista, tenga ítems activos y no haya sido pagado previamente.',
            ], 422);
        }

        return response()->json([
            'message' => 'El pago se registró y el comprobante se generó correctamente',
            'datosRegistrados' => $registro,
        ], 201);
    }

    // Traer un pago por id
    public function show(string $id)
    {
        $registro = $this->pagoService->getById((int) $id);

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

    // Actualizar un pago
    public function update(RequestPago $request, string $id)
    {
        $registroActualizado = $this->pagoService->update((int) $id, $request->validated());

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

    // Eliminar un pago
    public function destroy(string $id)
    {
        $validar = $this->pagoService->delete((int) $id);

        if (! $validar) {
            return response()->json([
                'message' => 'no se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El pago se eliminó correctamente',
        ], 200);
    }

    // Buscar comprobante de pago por id de pedido
    public function findByPedido(string $idPedido)
    {
        $registro = $this->pagoService->findByPedido((int) $idPedido);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró pago registrado para este pedido',
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el pago del pedido correctamente',
            'data' => $registro,
        ], 200);
    }

    // Buscar pago por número de comprobante
    public function findByComprobante(string $comprobante)
    {
        $registro = $this->pagoService->findByComprobante($comprobante);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró comprobante con ese número',
            ], 404);
        }

        return response()->json([
            'message' => 'Se encontró el comprobante correctamente',
            'data' => $registro,
        ], 200);
    }
}
