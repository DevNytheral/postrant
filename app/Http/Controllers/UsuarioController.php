<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestUsuario;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
    public function __construct(private UsuarioService $usuarioService) {}

    public function index(): JsonResponse
    {
        $registros = $this->usuarioService->getAll();

        return response()->json([
            'status' => 200,
            'message' => 'Se listaron los usuarios correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RequestUsuario $request): JsonResponse
    {
        $registro = $this->usuarioService->create($request->validated());

        return response()->json([
            'status' => 201,
            'message' => 'El usuario se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->usuarioService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el usuario con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el usuario correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(RequestUsuario $request, string $id): JsonResponse
    {
        $registroActualizado = $this->usuarioService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el usuario con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El usuario se actualizó correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->usuarioService->delete((int) $id);

        if (! $eliminado) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el usuario con ese ID',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'El usuario se eliminó correctamente',
        ], 200);
    }

    public function findByRol(int $id_rol): JsonResponse
    {
        $registros = $this->usuarioService->findByRol($id_rol);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los usuarios por rol correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByEstado(string $estado): JsonResponse
    {
        $registros = $this->usuarioService->findByEstado($estado);

        return response()->json([
            'status' => 200,
            'message' => 'Se buscaron los usuarios por estado correctamente',
            'data' => $registros,
        ], 200);
    }

    public function findByIdentificacion(string $num_identificacion): JsonResponse
    {
        $registro = $this->usuarioService->findByIdentificacion($num_identificacion);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el usuario con esa identificación',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el usuario correctamente',
            'data' => $registro,
        ], 200);
    }

    public function findByCorreo(string $correo): JsonResponse
    {
        $registro = $this->usuarioService->findByCorreo($correo);

        if (! $registro) {
            return response()->json([
                'status' => 404,
                'message' => 'No se encontró el usuario con ese correo electrónico',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Se encontró el usuario correctamente',
            'data' => $registro,
        ], 200);
    }
}
