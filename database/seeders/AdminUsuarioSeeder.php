<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUsuarioSeeder extends Seeder
{
    /**
     * Crea el administrador inicial del sistema.
     *
     * Lee las credenciales desde las variables de entorno ADMIN_CORREO y ADMIN_PASSWORD.
     */
    public function run(): void
    {
        $correo = env('ADMIN_CORREO');
        $password = env('ADMIN_PASSWORD');

        if (empty($correo) || empty($password)) {
            return;
        }

        User::firstOrCreate(
            ['correo' => $correo],
            [
                'nombre_completo' => env('ADMIN_NOMBRE', 'Administrador'),
                'password' => Hash::make($password),
                'rol' => 'administrador',
            ]
        );
    }
}
