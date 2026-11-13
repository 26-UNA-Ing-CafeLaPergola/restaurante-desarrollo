<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function inicio(): View
    {
        return view('cliente.inicio', ['user' => auth()->user()]);
    }

    public function perfil(): View
    {
        return view('cliente.perfil', ['user' => auth()->user()]);
    }

    public function editarForm(): View
    {
        return view('cliente.editar', ['user' => auth()->user()]);
    }

    public function actualizar(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $datos = $request->validate([
            'nombre_completo' => ['required', 'string', 'max:120'],
            'telefono'        => ['nullable', 'string', 'max:30'],
            'direccion'       => ['nullable', 'string', 'max:255'],
        ], [
            'nombre_completo.required' => 'El nombre es obligatorio.',
            'nombre_completo.max'      => 'El nombre no puede superar los 120 caracteres.',
        ]);

        $user->update($datos);

        return redirect()->route('cliente.editar')->with('mensaje', 'Tus datos se actualizaron correctamente.');
    }

    public function cambiarPassword(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'password_actual'          => ['required', 'string'],
            'password'                 => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).+$/', 'confirmed'],
            'password_confirmation'    => ['required', 'string'],
        ], [
            'password_actual.required'       => 'Debes ingresar tu contraseña actual.',
            'password.required'              => 'La nueva contraseña es obligatoria.',
            'password.min'                   => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex'                 => 'La contraseña debe tener al menos una mayúscula, una minúscula y un número.',
            'password.confirmed'             => 'Las contraseñas nuevas no coinciden.',
            'password_confirmation.required' => 'Debes confirmar la nueva contraseña.',
        ]);

        if (! Hash::check($request->password_actual, $user->password)) {
            return back()->withErrors(['password_actual' => 'La contraseña actual no es correcta.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->password)]);
        $user->reiniciarIntentosFallidos();

        return redirect()->route('cliente.editar')->with('mensaje', '¡Contraseña actualizada correctamente!');
    }
}
