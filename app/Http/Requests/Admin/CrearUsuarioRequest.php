<?php

namespace App\Http\Requests\Admin;

use App\Rules\CorreoConDominio;
use Illuminate\Foundation\Http\FormRequest;

class CrearUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_completo' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,correo', new CorreoConDominio()],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).+$/'],
            'rol' => ['required', 'string', 'in:administrador,mesero,cocina,cliente'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'nombre_completo.max' => 'El nombre completo no puede superar los 120 caracteres.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'correo.max' => 'El correo no es válido.',
            'correo.unique' => 'El correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe tener al menos una mayúscula, una minúscula y un número.',
            'rol.required' => 'El rol es obligatorio.',
            'rol.in' => 'Selecciona un rol válido.',
        ];
    }
}
