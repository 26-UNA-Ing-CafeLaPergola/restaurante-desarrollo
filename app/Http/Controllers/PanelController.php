<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class PanelController extends Controller
{
    /**
     * Panel mínimo post-login: muestra el nombre y el rol del usuario.
     */
    public function index(): RedirectResponse
    {
        $user = auth()->user();

        if (is_null($user)) {
            return redirect()->route('login');
        }

        return redirect()->route($user->rol === 'administrador' ? 'admin.usuarios' : 'cliente.inicio');
    }
}
