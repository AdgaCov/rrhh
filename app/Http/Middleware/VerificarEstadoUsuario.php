<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * - Cierra la sesión si la cuenta fue desactivada mientras estaba abierta.
 * - Obliga a cambiar la contraseña cuando debe_cambiar_password = true.
 */
class VerificarEstadoUsuario
{
    /** Rutas permitidas mientras la contraseña está pendiente de cambio. */
    private const RUTAS_PERMITIDAS = ['password.cambiar', 'password.cambiar.update', 'logout'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (! $user->activo) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'username' => __('La cuenta está desactivada. Comuníquese con RRHH.'),
            ]);
        }

        if ($user->debe_cambiar_password && ! $request->routeIs(self::RUTAS_PERMITIDAS)) {
            return redirect()->route('password.cambiar');
        }

        return $next($request);
    }
}
