<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Verifica que el usuario autenticado tenga el rol requerido.
     * Ejemplo de uso: middleware('rol:administrador')
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (is_null($user)) {
            return redirect()->route('login');
        }

        foreach ($roles as $rol) {
            if ($user->rol === $rol) {
                return $next($request);
            }
        }

        abort(403, 'No tiene permisos para acceder a esta sección.');
    }
}
