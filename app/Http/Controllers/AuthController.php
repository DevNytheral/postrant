<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Iniciar sesión y generar el token JWT.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $input = $request->validated();
        $login = $input['login'] ?? $input['correo'] ?? $input['nombre_usuario'];
        $password = $input['password'];

        // Buscar empleado por correo o por nombre_usuario (CU-02)
        $usuario = Usuario::with('rol')
            ->where('correo', $login)
            ->orWhere('nombre_usuario', $login)
            ->first();

        // 3a. Credenciales inválidas
        if (! $usuario || ! Hash::check($password, $usuario->password)) {
            return response()->json([
                'status' => 401,
                'message' => 'Usuario o contraseña incorrectos.',
            ], 401);
        }

        // 4a. Cuenta inactiva
        if ($usuario->estado !== 'activo') {
            return response()->json([
                'status' => 403,
                'message' => 'Cuenta deshabilitada, contacte al administrador.',
            ], 403);
        }

        // Generar token JWT con el guard de api
        $token = auth('api')->login($usuario);

        return $this->respondWithToken($token, $usuario, 'Inicio de sesión exitoso.');
    }

    /**
     * Obtener el perfil y permisos del usuario autenticado.
     */
    public function me(): JsonResponse
    {
        $usuario = auth('api')->user();

        if (! $usuario) {
            return response()->json([
                'status' => 401,
                'message' => 'No autenticado.',
            ], 401);
        }

        $usuario->loadMissing('rol');

        return response()->json([
            'status' => 200,
            'message' => 'Perfil del usuario obtenido correctamente.',
            'data' => [
                'usuario' => $usuario,
                'rol' => $usuario->getRolName(),
                'permisos' => $usuario->getPermissions(),
            ],
        ], 200);
    }

    /**
     * Cerrar sesión e invalidar el token actual.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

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
        $newToken = auth('api')->refresh();
        $usuario = auth('api')->user();

        if ($usuario) {
            $usuario->loadMissing('rol');
        }

        return $this->respondWithToken($newToken, $usuario, 'Token renovado correctamente.');
    }

    /**
     * Estructura estándar de respuesta con el token JWT.
     */
    protected function respondWithToken(string $token, ?Usuario $usuario, string $message): JsonResponse
    {
        return response()->json([
            'status' => 200,
            'message' => $message,
            'data' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() * 60,
                'usuario' => [
                    'id' => $usuario?->id,
                    'nombres' => $usuario?->nombres,
                    'apellidos' => $usuario?->apellidos,
                    'nombre_usuario' => $usuario?->nombre_usuario,
                    'correo' => $usuario?->correo,
                    'estado' => $usuario?->estado,
                    'rol' => $usuario?->getRolName(),
                    'permisos' => $usuario?->getPermissions() ?? [],
                ],
            ],
        ], 200);
    }
}
