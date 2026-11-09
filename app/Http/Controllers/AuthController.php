<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestLogin;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
            'token' => $resultado['token'],
            'data' => [
                'id_empleado' => $resultado['empleado']->id,
                'nombres' => $resultado['empleado']->nombres,
                'apellidos' => $resultado['empleado']->apellidos,
                'correo' => $resultado['empleado']->correo,
                'rol' => $resultado['empleado']->rol?->nombre_rol,
            ],
        ], 200);
    }

    public function me(Request $request): JsonResponse
    {
        $empleado = $request->user();

        if (! $empleado) {
            return response()->json([
                'status' => 401,
                'message' => 'No autenticado.',
            ], 401);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Perfil del empleado autenticado',
            'data' => [
                'id_empleado' => $empleado->id,
                'nombres' => $empleado->nombres,
                'apellidos' => $empleado->apellidos,
                'num_identificacion' => $empleado->num_identificacion,
                'telefono' => $empleado->telefono,
                'correo' => $empleado->correo,
                'nombre_usuario' => $empleado->nombre_usuario,
                'estado' => $empleado->estado,
                'rol' => $empleado->rol,
            ],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $empleado = $request->user();

        if ($empleado) {
            $this->authService->logout($empleado);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Sesión cerrada correctamente',
        ], 200);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'correo' => ['required', 'email'],
        ], [
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debe ingresar un correo electrónico válido.',
        ]);

        $resultado = $this->authService->forgotPassword($request->input('correo'));

        return response()->json([
            'status' => 200,
            'message' => $resultado['message'],
        ], 200);
    }
}
