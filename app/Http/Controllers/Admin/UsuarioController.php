<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CrearUsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    /**
     * Lista los usuarios del sistema (solo para administradores).
     */
    public function index(): View
    {
        $usuarios = User::orderBy('id')->get();

        return view('admin.usuarios.index', [
            'usuarios' => $usuarios,
        ]);
    }

    /**
     * Muestra el formulario de creación de un usuario interno.
     */
    public function create(): View
    {
        return view('admin.usuarios.create');
    }

    /**
     * Crea un usuario interno (administrador, mesero o cocina).
     */
    public function store(CrearUsuarioRequest $request): RedirectResponse
    {
        User::create([
            'nombre_completo' => $request->nombre_completo,
            'correo' => $request->correo,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('admin.usuarios')->with('mensaje', 'Usuario creado correctamente.');
    }
}
