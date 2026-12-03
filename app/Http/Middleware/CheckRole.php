<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Verifica que el usuario autenticado posea alguno de los roles autorizados.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'No autenticado.'], 401);
            }

            return redirect()->route('login');
        }

        if (! $user->activo) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Cuenta desactivada.'], 403);
            }

            abort(403, 'Tu cuenta se encuentra desactivada.');
        }

        $currentRole = $user->getRoleName();

        if ($roles !== [] && ! in_array($currentRole, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Acceso denegado. Se requiere rol autorizado.',
                ], 403);
            }

            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
