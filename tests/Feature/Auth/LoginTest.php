<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_con_credenciales_validas_redirige_a_panel(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $response = $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/panel');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_con_contrasena_incorrecta_incrementa_intentos_fallidos_y_muestra_error(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $response = $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'WrongPass1',
        ]);

        $response->assertSessionHasErrors('correo');
        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'correo' => 'cliente@test.com',
            'intentos_fallidos' => 1,
        ]);
    }

    public function test_login_con_credenciales_validas_reinicia_intentos_fallidos(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
            'intentos_fallidos' => 2,
            'bloqueado_hasta' => null,
        ]);

        $response = $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/panel');
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertEquals(0, $user->intentos_fallidos);
        $this->assertNull($user->bloqueado_hasta);
    }

    public function test_bloqueo_al_quinto_intento_fallido_y_rechazo_mientras_esta_bloqueado(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
            'intentos_fallidos' => 0,
        ]);

        // Primeros 4 intentos fallidos: el usuario aún no está bloqueado.
        for ($intento = 1; $intento <= 4; $intento++) {
            $response = $this->post(route('login'), [
                'correo' => $user->correo,
                'password' => 'WrongPass1',
            ]);

            $response->assertSessionHasErrors('correo');
        }

        $this->assertDatabaseHas('users', [
            'correo' => 'cliente@test.com',
            'intentos_fallidos' => 4,
        ]);

        // Al llegar al 5.º intento fallido la cuenta se bloquea.
        $response = $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'WrongPass1',
        ]);

        $response->assertSessionHasErrors('correo');

        $user->refresh();
        $this->assertNotNull($user->bloqueado_hasta);
        $this->assertTrue($user->estaBloqueada());

        // Mientras la cuenta esté bloqueada se rechaza cualquier intento.
        $response = $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'Password123',
        ]);

        $response->assertSessionHasErrors('correo');
        $this->assertGuest();
    }

    public function test_logout_cierra_la_sesion(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'Password123',
        ]);

        $this->assertAuthenticatedAs($user);

        $response = $this->post(route('logout'));

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_la_vista_de_login_contiene_token_csrf_y_formulario_post(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('name="_token"', false);
        $response->assertSee('method="POST"', false);
    }

    public function test_login_de_navegador_obtiene_token_de_sesion_y_redirige_a_panel(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        // Flujo de navegador: primero se obtiene la página, se toma el token
        // CSRF de la sesión y luego se envía el formulario de login.
        $response = $this->get(route('login'));
        $response->assertOk();

        $token = $this->app['session']->token();

        $response = $this->post(route('login'), [
            '_token' => $token,
            'correo' => $user->correo,
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/panel');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_exitoso_registra_fecha_de_ultimo_acceso_e_ip(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Test',
            'correo' => 'cliente2@test.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->assertNull($user->ultimo_login_at);
        $this->assertNull($user->ip_ultimo_login);

        $this->post(route('login'), [
            'correo' => $user->correo,
            'password' => 'Password123',
        ]);

        $user->refresh();
        $this->assertNotNull($user->ultimo_login_at);
        $this->assertEquals('127.0.0.1', $user->ip_ultimo_login);
    }
}
