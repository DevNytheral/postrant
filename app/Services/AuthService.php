<?php

namespace App\Services;

use App\Interfaces\EmpleadoInterface;
use Illuminate\Support\Facades\Hash;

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

        return [
            'status' => 200,
            'message' => 'Autenticación exitosa',
            'empleado' => $empleado,
        ];
    }
}
