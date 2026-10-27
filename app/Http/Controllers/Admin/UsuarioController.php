<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CrearUsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function edit(User $usuario): View
    {
        return view('admin.usuarios.edit', compact('usuario'));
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

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'nombre_completo' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,correo,'.$usuario->id],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'rol' => ['required', 'string', 'in:administrador,mesero,cocina,cliente'],
            'password' => ['nullable', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\\d).+$/'],
        ], [
            'correo.unique' => 'Ese correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra y un número.',
        ]);

        if (! empty($datos['password'])) {
            $datos['password'] = Hash::make($datos['password']);
        } else {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('admin.usuarios')->with('mensaje', 'Los datos del usuario se actualizaron.');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        if ($usuario->is(auth()->user())) {
            return redirect()->route('admin.usuarios')->with('error', 'No puedes eliminar tu propia cuenta mientras estás conectado.');
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios')->with('mensaje', 'Usuario eliminado correctamente.');
    }
}
