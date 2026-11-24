<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Valida que el usuario autenticado tenga al menos uno de los roles solicitados.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        if (! $user->hasRole($roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Acceso denegado. No posee los roles requeridos para esta acción.',
                'roles_permitidos' => $roles,
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
