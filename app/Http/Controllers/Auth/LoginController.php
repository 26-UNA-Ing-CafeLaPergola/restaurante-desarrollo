<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->esAdministrador() ? 'admin.usuarios' : 'cliente.inicio');
        }

        return view('auth.login');
    }

    /**
     * Valida las credenciales y autentica al usuario.
     *
     * - Credenciales incorrectas: mensaje genérico ("Credenciales incorrectas").
     * - Cuenta bloqueada: se rechaza el acceso mostrando el tiempo restante.
     * - Login correcto: reinicia el contador de intentos fallidos.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('correo', 'password');
        $user = User::where('correo', $request->correo)->first();

        if ($user && $user->estaBloqueada()) {
            $minutosRestantes = (int) $user->bloqueado_hasta->diffInMinutes(now());

            return redirect()->route('login')->withErrors([
                'correo' => 'Su cuenta está bloqueada. Inténtalo de nuevo en '.$minutosRestantes.' minutos.',
            ])->withInput(['correo' => $request->correo]);
        }

        if ($user && ! $user->estaActivo()) {
            return redirect()->route('login')->withErrors([
                'correo' => 'Su cuenta está desactivada. Contacta con el administrador del restaurante.',
            ])->withInput(['correo' => $request->correo]);
        }

        if (Auth::attempt($credentials, false)) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();
            $user->reiniciarIntentosFallidos();
            $user->update([
                'ultimo_login_at' => now(),
                'ip_ultimo_login' => $request->ip(),
            ]);

            return redirect()->route('panel');
        }

        if ($user) {
            $user->registrarIntentoFallido();
        }

        return redirect()->route('login')->withErrors([
            'correo' => 'Credenciales incorrectas',
        ])->withInput(['correo' => $request->correo]);
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalida la sesión actual y regenera el token CSRF.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
