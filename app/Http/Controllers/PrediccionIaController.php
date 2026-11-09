<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestPrediccionIa;
use App\Services\PrediccionIaService;

class PrediccionIaController extends Controller
{
    public function __construct(private PrediccionIaService $prediccionIaService)
    {
    }

    public function index()
    {
        $registros = $this->prediccionIaService->getAll();

        return response()->json([
            'message'  => "Se listaron las predicciones correctamente",
            'data' => $registros
        ], 200);
    }

    public function store(RequestPrediccionIa $request)
    {
        $registroPrediccion = $this->prediccionIaService->create($request->validated());
                
        return response()->json([
            'message' => 'La predicción se registró correctamente',
            'datosRegistrados' => $registroPrediccion
        ], 201);
    }

    public function show(string $id)
    {
        $registro = $this->prediccionIaService->getById($id);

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

    public function update(RequestPrediccionIa $request, string $id)
    {
        $registroActualizado = $this->prediccionIaService->update($id, $request->validated());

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
        $validar = $this->prediccionIaService->delete($id);
        
        if(!$validar) {
            return response()->json([
                'message' => 'Manito no se encontró el registro con ese id'
            ], 404);
        }

        return response()->json([
            'message' =>'La predicción se eliminó correctamente',
        ], 200);
    }

    // Filtros específicos de PrediccionIa
    public function getByInsumo(string $id_insumo)
    {
        $registros = $this->prediccionIaService->getByInsumo($id_insumo);
        return response()->json(['data' => $registros], 200);
    }

    public function getByNivelRiesgo(string $nivel_riesgo)
    {
        $registros = $this->prediccionIaService->getByNivelRiesgo($nivel_riesgo);
        return response()->json(['data' => $registros], 200);
    }

    public function getByEstado(string $estado)
    {
        $registros = $this->prediccionIaService->getByEstado($estado);
        return response()->json(['data' => $registros], 200);
    }

    public function getByHorizonteDias(string $horizonte_dias)
    {
        $registros = $this->prediccionIaService->getByHorizonteDias($horizonte_dias);
        return response()->json(['data' => $registros], 200);
    }
}