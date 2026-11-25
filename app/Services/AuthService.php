<?php

namespace App\Services;

use App\Interfaces\UsuarioInterface;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected UsuarioInterface $usuarioRepository
    ) {}

    /**
     * Autenticar un usuario y generar el token JWT.
     *
     * @return array{success: bool, status: int, message: string, data?: array}
     */
    public function login(string $login, string $password): array
    {
        $usuario = $this->usuarioRepository->findByUsernameOrEmail($login);

        if (! $usuario || ! Hash::check($password, $usuario->password)) {
            return [
                'success' => false,
                'status' => 401,
                'message' => 'Usuario o contraseña incorrectos.',
            ];
        }

        if ($usuario->estado !== 'activo') {
            return [
                'success' => false,
                'status' => 403,
                'message' => 'Cuenta deshabilitada, contacte al administrador.',
            ];
        }

        $token = auth('api')->login($usuario);

        return [
            'success' => true,
            'status' => 200,
            'message' => 'Inicio de sesión exitoso.',
            'data' => $this->formatTokenData($token, $usuario),
        ];
    }

    /**
     * Obtener el perfil y permisos del usuario autenticado.
     */
    public function me(): ?array
    {
        $usuario = auth('api')->user();

        if (! $usuario) {
            return null;
        }

        $usuario->loadMissing('rol');

        return [
            'usuario' => $usuario,
            'rol' => $usuario->getRolName(),
            'permisos' => $usuario->getPermissions(),
        ];
    }

    /**
     * Cerrar sesión e invalidar el token actual.
     */
    public function logout(): void
    {
        auth('api')->logout();
    }

    /**
     * Renovar el token JWT.
     */
    public function refresh(): array
    {
        $newToken = auth('api')->refresh();
        $usuario = auth('api')->user();

        if ($usuario) {
            $usuario->loadMissing('rol');
        }

        return $this->formatTokenData($newToken, $usuario);
    }

    /**
     * Estructura estándar de datos del token JWT.
     */
    public function formatTokenData(string $token, ?Usuario $usuario): array
    {
        return [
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
        ];
    }
}
