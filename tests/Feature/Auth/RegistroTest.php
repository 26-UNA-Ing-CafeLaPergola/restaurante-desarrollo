<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistroTest extends TestCase
{
    use RefreshDatabase;

    public function test_registro_publico_crea_usuario_con_rol_cliente(): void
    {
        $response = $this->post(route('registro.store'), [
            'nombre_completo' => 'Nuevo Cliente',
            'correo' => 'nuevo@example.com',
            'telefono' => '1234567890',
            'direccion' => 'Calle Falsa 123',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            // El rol siempre debe ser "cliente" y nunca se toma del request.
            'rol' => 'administrador',
        ]);

        $response->assertRedirect(route('cliente.inicio'));
        $this->assertAuthenticated();

        $this->get(route('cliente.inicio'))
            ->assertOk()
            ->assertSee('Nuevo Cliente');

        $this->assertDatabaseHas('users', [
            'correo' => 'nuevo@example.com',
            'rol' => 'cliente',
        ]);
    }

    public function test_registro_con_correo_duplicado_falla(): void
    {
        User::create([
            'nombre_completo' => 'Cliente Existente',
            'correo' => 'duplicado@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $response = $this->post(route('registro.store'), [
            'nombre_completo' => 'Otro Cliente',
            'correo' => 'duplicado@example.com',
            'telefono' => '1234567890',
            'direccion' => 'Calle Falsa 123',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertSessionHasErrors('correo');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registro_con_campos_obligatorios_vacios_falla(): void
    {
        $response = $this->post(route('registro.store'), [
            'nombre_completo' => '',
            'correo' => '',
            'telefono' => '',
            'direccion' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['nombre_completo', 'correo', 'password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registro_con_password_debil_o_sin_confirmacion_falla(): void
    {
        // Contraseña sin el mínimo de caracteres o sin letra y número.
        $response = $this->post(route('registro.store'), [
            'nombre_completo' => 'Cliente Fuerte',
            'correo' => 'cliente2@example.com',
            'telefono' => '1234567890',
            'direccion' => 'Calle Falsa 123',
            'password' => 'abc',
            'password_confirmation' => 'abc',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);

        // Contraseña y confirmación no coinciden.
        $response = $this->post(route('registro.store'), [
            'nombre_completo' => 'Cliente Fuerte',
            'correo' => 'cliente3@example.com',
            'telefono' => '1234567890',
            'direccion' => 'Calle Falsa 123',
            'password' => 'Password123',
            'password_confirmation' => 'OtraPassword1',
        ]);

        $response->assertSessionHasErrors('password_confirmation');
        $this->assertDatabaseCount('users', 0);
    }
}
