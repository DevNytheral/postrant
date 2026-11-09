<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestEmpleado;
use App\Services\EmpleadoService;
use Illuminate\Http\JsonResponse;

class EmpleadoController extends Controller
{
    public function __construct(private EmpleadoService $empleadoService) {}

    public function index(): JsonResponse
    {
        $registros = $this->empleadoService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los empleados correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestEmpleado $request): JsonResponse
    {
        $registro = $this->empleadoService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'El empleado se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->empleadoService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el empleado con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el empleado correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestEmpleado $request, string $id): JsonResponse
    {
        $registroActualizado = $this->empleadoService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el empleado con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El empleado se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->empleadoService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el empleado con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El empleado se eliminó correctamente',
        ], 200);
    }

    public function findByRol(int $id_rol): JsonResponse
    {
        $registros = $this->empleadoService->findByRol($id_rol);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los empleados por rol correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByEstado(string $estado): JsonResponse
    {
        $registros = $this->empleadoService->findByEstado($estado);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los empleados por estado correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByIdentificacion(string $num_identificacion): JsonResponse
    {
        $registro = $this->empleadoService->findByIdentificacion($num_identificacion);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el empleado con esa identificación',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el empleado correctamente',
            'data' => $registro,
        ], 200);
    }

    public function findByCorreo(string $correo): JsonResponse
    {
        $registro = $this->empleadoService->findByCorreo($correo);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el empleado con ese correo electrónico',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el empleado correctamente',
            'data' => $registro,
        ], 200);
    }
}
