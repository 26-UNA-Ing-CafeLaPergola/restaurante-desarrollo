<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CorreoConDominio implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $partes = explode('@', (string) $value);

        if (count($partes) !== 2 || empty($partes[1])) {
            $fail('El correo no tiene un formato válido.');
            return;
        }

        $dominio = $partes[1];

        if (! checkdnsrr($dominio, 'MX') && ! checkdnsrr($dominio, 'A')) {
            $fail('El dominio del correo (:attribute) no existe o no tiene servidor de correo configurado.');
        }
    }
}
