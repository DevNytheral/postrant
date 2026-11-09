<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestCompra;
use App\Services\CompraService;

class CompraController extends Controller
{
    public function __construct(private CompraService $compraService)
    {
    }

    public function index()
    {
        $registros = $this->compraService->getAll();

        return response()->json([
            'message'  => "Se listaron las compras correctamente",
            'data' => $registros
        ], 200);
    }

    public function store(RequestCompra $request)
    {
        $registroCompra = $this->compraService->create($request->validated());
                
        return response()->json([
            'message' => 'La compra se registró correctamente',
            'datosRegistrados' => $registroCompra
        ], 201);
    }

    public function show(string $id)
    {
        $registro = $this->compraService->getById($id);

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

    public function update(RequestCompra $request, string $id)
    {
        $registroActualizado = $this->compraService->update($id, $request->validated());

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
        $validar = $this->compraService->delete($id);
        
        if(!$validar) {
            return response()->json([
                'message' => 'Manito no se encontró el registro con ese id'
            ], 404);
        }

        return response()->json([
            'message' =>'La compra se eliminó correctamente',
        ], 200);
    }

    // Filtros específicos de Compra
    public function getByProveedor(string $id_proveedor)
    {
        $registros = $this->compraService->getByProveedor($id_proveedor);
        return response()->json(['data' => $registros], 200);
    }

    public function getByEmpleado(string $id_empleado)
    {
        $registros = $this->compraService->getByEmpleado($id_empleado);
        return response()->json(['data' => $registros], 200);
    }

    public function getByFecha(string $fecha_compra)
    {
        $registros = $this->compraService->getByFecha($fecha_compra);
        return response()->json(['data' => $registros], 200);
    }

    public function findByNumeroFactura(string $numero_factura_proveedor)
    {
        $registro = $this->compraService->findByNumeroFactura($numero_factura_proveedor);
        if (!$registro) {
            return response()->json(['message' => 'No se encontró compra con esa factura'], 404);
        }
        return response()->json(['data' => $registro], 200);
    }
}