<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegistroRequest extends FormRequest
{
    /**
     * Determina si el usuario puede realizar la petición.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación en español.
     */
    public function rules(): array
    {
        return [
            'nombre_completo' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,correo'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{1,20}$/'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'password_confirmation' => ['required', 'string', 'min:8', 'same:password'],
        ];
    }

    /**
     * Mensajes de validación en español.
     */
    public function messages(): array
    {
        return [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'nombre_completo.max' => 'El nombre completo no puede superar los 120 caracteres.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'correo.max' => 'El correo no es válido.',
            'correo.unique' => 'El correo ya está registrado.',
            'telefono.max' => 'El teléfono no puede tener más de 20 caracteres.',
            'telefono.regex' => 'El teléfono solo puede contener dígitos, espacios, guiones y signos +.',
            'direccion.max' => 'La dirección no puede superar los 255 caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra y un número.',
            'password_confirmation.required' => 'La confirmación de la contraseña es obligatoria.',
            'password_confirmation.same' => 'Las contraseñas no coinciden.',
        ];
    }
}
