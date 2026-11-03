<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AsegurarCuentaActiva
{
    /**
     * Cierra la sesión si la cuenta fue desactivada por un administrador.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->estaActivo()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'correo' => 'Su cuenta está desactivada. Contacta con el administrador del restaurante.',
            ]);
        }

        return $next($request);
    }
}
