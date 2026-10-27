<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistroRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegistroController extends Controller
{
    /**
     * Muestra el formulario de registro público de clientes.
     */
    public function showRegistro()
    {
        if (Auth::check()) {
            return redirect()->route('panel');
        }

        return view('auth.registro');
    }

    /**
     * Registra un nuevo cliente.
     *
     * El rol siempre es "cliente"; nunca se toma del request.
     */
    public function store(RegistroRequest $request): RedirectResponse
    {
        $user = User::create([
            'nombre_completo' => $request->nombre_completo,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'password' => Hash::make($request->password),
            'rol' => 'cliente',
        ]);

        Auth::login($user);

        return redirect()->route('cliente.inicio');
    }
}
