<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestLogin;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function login(RequestLogin $request): JsonResponse
    {
        $credenciales = $request->validated();
        $resultado = $this->authService->login(
            $credenciales['username_or_email'],
            $credenciales['password']
        );

        if ($resultado['status'] !== 200) {
            return response()->json([
                'status' => $resultado['status'],
                'message' => $resultado['message'],
            ], $resultado['status']);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Autenticación exitosa',
            'data' => [
                'id_empleado' => $resultado['empleado']->id,
                'nombres' => $resultado['empleado']->nombres,
                'apellidos' => $resultado['empleado']->apellidos,
                'correo' => $resultado['empleado']->correo,
                'rol' => $resultado['empleado']->rol?->nombre_rol,
            ],
        ], 200);
    }
}
