<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestDetalleCompra;
use App\Services\DetalleCompraService;

class DetalleCompraController extends Controller
{
    public function __construct(private DetalleCompraService $detalleCompraService)
    {
    }

    public function index()
    {
        $registros = $this->detalleCompraService->getAll();

        return response()->json([
            'message'  => "Se listaron los detalles de compra correctamente",
            'data' => $registros
        ], 200);
    }

    public function store(RequestDetalleCompra $request)
    {
        $registroDetalle = $this->detalleCompraService->create($request->validated());
                
        return response()->json([
            'message' => 'El detalle de compra se creó correctamente',
            'datosRegistrados' => $registroDetalle
        ], 201);
    }

    public function show(string $id)
    {
        $registro = $this->detalleCompraService->getById($id);

        if(!$registro) {
            return response()->json([
                'message' => 'Manito no se encontró el registro con ese id'
            ], 404);
        }

        return response()->json([
            'message' =>'Se listó el registro correctamente',
            'data'=>$registro
        ], 200);
    }

    public function update(RequestDetalleCompra $request, string $id)
    {
        $registroActualizado = $this->detalleCompraService->update($id, $request->validated());

        if(!$registroActualizado) {
            return response()->json([
                'message' => 'Manito no se encontró el registro con ese id'
            ], 404);
        }

        return response()->json([
            'message' =>'Se actualizó el registro correctamente',
            'data'=>$registroActualizado
        ], 200);
    }

    public function destroy(string $id)
    {
        $validar = $this->detalleCompraService->delete($id);
        
        if(!$validar) {
            return response()->json([
                'message' => 'Manito no se encontró el registro con ese id'
            ], 404);
        }

        return response()->json([
            'message' =>'El detalle de compra se eliminó correctamente',
        ], 200);
    }

    // Filtros específicos de DetalleCompra
    public function getByCompra(string $id_compra)
    {
        $registros = $this->detalleCompraService->getByCompra($id_compra);
        return response()->json(['data' => $registros], 200);
    }

    public function getByInsumo(string $id_insumo)
    {
        $registros = $this->detalleCompraService->getByInsumo($id_insumo);
        return response()->json(['data' => $registros], 200);
    }
}