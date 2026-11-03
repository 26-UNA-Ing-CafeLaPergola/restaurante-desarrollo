<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioEstadoTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(string $correo, string $rol, bool $activo = true): User
    {
        return User::create([
            'nombre_completo' => ucfirst($rol).' de Prueba',
            'correo' => $correo,
            'password' => Hash::make('Password123'),
            'rol' => $rol,
            'activo' => $activo,
        ]);
    }

    public function test_administrador_puede_desactivar_y_reactivar_una_cuenta(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador');
        $mesero = $this->crearUsuario('mesero@restaurante.com', 'mesero');

        $this->actingAs($admin)
            ->patch(route('admin.usuarios.estado', $mesero))
            ->assertRedirect(route('admin.usuarios'))
            ->assertSessionHas('mensaje');

        $this->assertDatabaseHas('users', [
            'correo' => 'mesero@restaurante.com',
            'activo' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.usuarios.estado', $mesero))
            ->assertRedirect(route('admin.usuarios'));

        $this->assertDatabaseHas('users', [
            'correo' => 'mesero@restaurante.com',
            'activo' => true,
        ]);
    }

    public function test_administrador_no_puede_desactivar_su_propia_cuenta(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador');

        $this->actingAs($admin)
            ->patch(route('admin.usuarios.estado', $admin))
            ->assertRedirect(route('admin.usuarios'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'correo' => 'admin@restaurante.com',
            'activo' => true,
        ]);
    }

    public function test_no_se_puede_desactivar_al_ultimo_administrador_activo(): void
    {
        $adminInactivo = $this->crearUsuario('inactivo@restaurante.com', 'administrador', false);
        $ultimoAdminActivo = $this->crearUsuario('unico@restaurante.com', 'administrador');

        $this->actingAs($adminInactivo);

        // Se invoca el controlador directamente porque el middleware "activo"
        // impediría que una cuenta desactivada llegara por HTTP.
        $response = app(\App\Http\Controllers\Admin\UsuarioController::class)
            ->cambiarEstado($ultimoAdminActivo);

        $this->assertSame(route('admin.usuarios'), $response->getTargetUrl());
        $this->assertTrue(session()->has('error'));

        $this->assertDatabaseHas('users', [
            'correo' => 'unico@restaurante.com',
            'activo' => true,
        ]);
    }

    public function test_listado_permite_buscar_y_filtrar_por_rol_y_estado(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador');
        $this->crearUsuario('ana.mesera@restaurante.com', 'mesero');
        $this->crearUsuario('carlos.cocina@restaurante.com', 'cocina', false);

        $this->actingAs($admin)
            ->get(route('admin.usuarios', ['buscar' => 'ana']))
            ->assertOk()
            ->assertSee('ana.mesera@restaurante.com')
            ->assertDontSee('carlos.cocina@restaurante.com');

        $this->actingAs($admin)
            ->get(route('admin.usuarios', ['rol' => 'cocina']))
            ->assertOk()
            ->assertSee('carlos.cocina@restaurante.com')
            ->assertDontSee('ana.mesera@restaurante.com');

        $this->actingAs($admin)
            ->get(route('admin.usuarios', ['estado' => 'inactivo']))
            ->assertOk()
            ->assertSee('carlos.cocina@restaurante.com')
            ->assertDontSee('ana.mesera@restaurante.com');
    }

    public function test_una_sesion_de_una_cuenta_desactivada_se_cierra(): void
    {
        $cliente = $this->crearUsuario('cliente@restaurante.com', 'cliente', false);

        $this->actingAs($cliente)
            ->get(route('panel'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('correo');

        $this->assertGuest();
    }

    public function test_login_rechaza_una_cuenta_desactivada(): void
    {
        $this->crearUsuario('desactivado@restaurante.com', 'cliente', false);

        $response = $this->post(route('login'), [
            'correo' => 'desactivado@restaurante.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('correo');
        $this->assertGuest();

        $this->assertDatabaseHas('users', [
            'correo' => 'desactivado@restaurante.com',
            'intentos_fallidos' => 0,
        ]);
    }

    public function test_administrador_puede_desbloquear_cuenta_bloqueada(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador');
        $cliente = $this->crearUsuario('bloqueado@restaurante.com', 'cliente');

        $cliente->intentos_fallidos = 5;
        $cliente->bloqueado_hasta = now()->addMinutes(15);
        $cliente->save();

        $this->assertTrue($cliente->estaBloqueada());

        $this->actingAs($admin)
            ->patch(route('admin.usuarios.desbloquear', $cliente))
            ->assertRedirect(route('admin.usuarios'))
            ->assertSessionHas('mensaje');

        $cliente->refresh();
        $this->assertFalse($cliente->estaBloqueada());
        $this->assertSame(0, $cliente->intentos_fallidos);
        $this->assertNull($cliente->bloqueado_hasta);
    }

    public function test_administrador_puede_filtrar_por_estado_bloqueado(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador');
        $bloqueado = $this->crearUsuario('usuario.bloqueado@restaurante.com', 'cliente');
        $bloqueado->intentos_fallidos = 5;
        $bloqueado->bloqueado_hasta = now()->addMinutes(15);
        $bloqueado->save();

        $activo = $this->crearUsuario('usuario.activo@restaurante.com', 'cliente');

        $this->actingAs($admin)
            ->get(route('admin.usuarios', ['estado' => 'bloqueado']))
            ->assertOk()
            ->assertSee('usuario.bloqueado@restaurante.com')
            ->assertDontSee('usuario.activo@restaurante.com');
    }
}
