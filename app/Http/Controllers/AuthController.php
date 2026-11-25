<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Iniciar sesión y generar el token JWT.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $input = $request->validated();
        $login = $input['login'] ?? $input['correo'] ?? $input['nombre_usuario'];
        $password = $input['password'];

        $result = $this->authService->login($login, $password);

        if (! $result['success']) {
            return response()->json([
                'status' => $result['status'],
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'status' => 200,
            'message' => $result['message'],
            'data' => $result['data'],
        ], 200);
    }

    /**
     * Obtener el perfil y permisos del usuario autenticado.
     */
    public function me(): JsonResponse
    {
        $data = $this->authService->me();

        if (! $data) {
            return response()->json([
                'status' => 401,
                'message' => 'No autenticado.',
            ], 401);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Perfil del usuario obtenido correctamente.',
            'data' => $data,
        ], 200);
    }

    /**
     * Cerrar sesión e invalidar el token actual.
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'status' => 200,
            'message' => 'Sesión cerrada correctamente.',
        ], 200);
    }

    /**
     * Renovar el token JWT vencido o próximo a vencer.
     */
    public function refresh(): JsonResponse
    {
        $data = $this->authService->refresh();

        return response()->json([
            'status' => 200,
            'message' => 'Token renovado correctamente.',
            'data' => $data,
        ], 200);
    }
}
