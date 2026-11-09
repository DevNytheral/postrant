<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestProveedor;
use App\Services\ProveedorService;

class ProveedorController extends Controller
{
    public function __construct(private ProveedorService $proveedorService)
    {
    }

    public function index()
    {
        $registros = $this->proveedorService->getAll();

        return response()->json([
            'message'  => "Se listaron los proveedores correctamente",
            'data' => $registros
        ], 200);
    }

    public function store(RequestProveedor $request)
    {
        $registroProveedor = $this->proveedorService->create($request->validated());
                
        return response()->json([
            'message' => 'El proveedor se creó correctamente',
            'datosRegistrados' => $registroProveedor
        ], 201);
    }

    public function show(string $id)
    {
        $registro = $this->proveedorService->getById($id);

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

    public function update(RequestProveedor $request, string $id)
    {
        $registroActualizado = $this->proveedorService->update($id, $request->validated());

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
        $validar = $this->proveedorService->delete($id);
        
        if(!$validar) {
            return response()->json([
                'message' => 'Manito no se encontró el registro con ese id'
            ], 404);
        }

        return response()->json([
            'message' =>'El proveedor se eliminó correctamente',
        ], 200);
    }

    // Filtros específicos de Proveedor
    public function getByEstado(string $estado)
    {
        $registros = $this->proveedorService->getByEstado($estado);
        return response()->json(['data' => $registros], 200);
    }

    public function findByNit(string $nit)
    {
        $registro = $this->proveedorService->findByNit($nit);
        if (!$registro) {
            return response()->json(['message' => 'No se encontró proveedor con ese NIT'], 404);
        }
        return response()->json(['data' => $registro], 200);
    }

    public function findByRazonSocial(string $razon_social)
    {
        $registros = $this->proveedorService->findByRazonSocial($razon_social);
        return response()->json(['data' => $registros], 200);
    }

    public function findByCorreo(string $correo)
    {
        $registro = $this->proveedorService->findByCorreo($correo);
        if (!$registro) {
            return response()->json(['message' => 'No se encontró proveedor con ese correo'], 404);
        }
        return response()->json(['data' => $registro], 200);
    }
}