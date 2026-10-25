<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrador_puede_crear_usuarios_internos(): void
    {
        $admin = User::create([
            'nombre_completo' => 'Administrador',
            'correo' => 'admin@restaurante.com',
            'password' => Hash::make('Admin1234'),
            'rol' => 'administrador',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'nombre_completo' => 'Mesero Uno',
            'correo' => 'mesero@restaurante.com',
            'password' => 'Password123',
            'rol' => 'mesero',
        ]);

        $response->assertRedirect(route('admin.usuarios'));
        $this->assertDatabaseHas('users', [
            'correo' => 'mesero@restaurante.com',
            'rol' => 'mesero',
        ]);
    }

    public function test_mesero_cocina_y_cliente_reciben_403_en_admin_usuarios(): void
    {
        foreach (['mesero', 'cocina', 'cliente'] as $rol) {
            $user = User::create([
                'nombre_completo' => ucfirst($rol).' Test',
                'correo' => $rol.'@restaurante.com',
                'password' => Hash::make('Password123'),
                'rol' => $rol,
            ]);

            $this->actingAs($user)->get(route('admin.usuarios'))->assertForbidden();
        }
    }

    public function test_invitado_es_redirigido_a_login_al_acceder_a_admin_usuarios(): void
    {
        $this->get(route('admin.usuarios'))->assertRedirect('/login');
    }
}
