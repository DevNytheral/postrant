<?php

namespace App\Services;

use App\Interfaces\EmpleadoInterface;
use App\Models\Empleado;
use App\Models\PasswordResetToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    public function __construct(private EmpleadoInterface $empleadoRepository) {}

    public function login(string $login, string $password): array
    {
        $empleado = $this->empleadoRepository->findByUsernameOrEmail($login);

        if (! $empleado || ! Hash::check($password, $empleado->password)) {
            return [
                'status' => 401,
                'message' => 'Credenciales inválidas.',
            ];
        }

        if ($empleado->estado !== 'activo') {
            return [
                'status' => 403,
                'message' => 'El empleado se encuentra inactivo. Comuníquese con el administrador.',
            ];
        }

        $token = $empleado->createToken('postrant_auth_token')->plainTextToken;

        return [
            'status' => 200,
            'message' => 'Autenticación exitosa',
            'token' => $token,
            'empleado' => $empleado,
        ];
    }

    public function logout(Empleado $empleado): bool
    {
        if ($empleado->currentAccessToken()) {
            $empleado->currentAccessToken()->delete();
        }

        return true;
    }

    public function forgotPassword(string $correo): array
    {
        $empleado = $this->empleadoRepository->findByCorreo($correo);

        if ($empleado) {
            $token = Str::random(64);
            PasswordResetToken::updateOrCreate(
                ['correo' => $correo],
                [
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]
            );
        }

        return [
            'status' => 200,
            'message' => 'Si el correo está registrado, se ha enviado un enlace de recuperación.',
        ];
    }
}
