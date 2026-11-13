<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_password_se_guarda_como_hash_bcrypt(): void
    {
        $user = User::create([
            'nombre_completo' => 'Juan Pérez',
            'correo' => 'juan@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->assertNotEquals('Password123', $user->password);
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_es_administrador(): void
    {
        $administrador = User::create([
            'nombre_completo' => 'Admin',
            'correo' => 'admin@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'administrador',
        ]);

        $cliente = User::create([
            'nombre_completo' => 'Cliente',
            'correo' => 'cliente@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->assertTrue($administrador->esAdministrador());
        $this->assertFalse($cliente->esAdministrador());
    }

    public function test_la_cuenta_esta_activa_por_defecto_y_respeta_el_valor_asignado(): void
    {
        $user = User::create([
            'nombre_completo' => 'Juan Pérez',
            'correo' => 'juan@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->assertTrue($user->estaActivo());

        $user->activo = false;
        $user->save();

        $this->assertFalse($user->estaActivo());

        $user->activo = true;
        $user->save();

        $this->assertTrue($user->estaActivo());
    }

    public function test_cuenta_bloqueada(): void
    {
        $user = User::create([
            'nombre_completo' => 'Juan Pérez',
            'correo' => 'juan@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->assertFalse($user->estaBloqueada());

        $user->bloqueado_hasta = now()->addMinutes(15);
        $user->save();

        $this->assertTrue($user->estaBloqueada());

        $user->bloqueado_hasta = now()->subMinutes(15);
        $user->save();

        $this->assertFalse($user->estaBloqueada());
    }

    public function test_incremento_y_reinicio_de_intentos_fallidos(): void
    {
        $user = User::create([
            'nombre_completo' => 'Juan Pérez',
            'correo' => 'juan@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $user->registrarIntentoFallido();
        $user->registrarIntentoFallido();

        $this->assertEquals(2, $user->intentos_fallidos);
        $this->assertFalse($user->estaBloqueada());

        $user->registrarIntentoFallido();
        $user->registrarIntentoFallido();
        $user->registrarIntentoFallido();

        $this->assertEquals(5, $user->intentos_fallidos);
        $this->assertNotNull($user->bloqueado_hasta);
        $this->assertTrue($user->estaBloqueada());

        $user->reiniciarIntentosFallidos();

        $this->assertEquals(0, $user->intentos_fallidos);
        $this->assertNull($user->bloqueado_hasta);
        $this->assertFalse($user->estaBloqueada());
    }

    public function test_password_incorrecta_no_pasa_verificacion_de_hash(): void
    {
        $hash = Hash::make('Password123');

        $this->assertFalse(Hash::check('wrongpassword', $hash));
        $this->assertFalse(Hash::check('', $hash));
        $this->assertFalse(Hash::check('password123', $hash)); // sin mayúscula
        $this->assertTrue(Hash::check('Password123', $hash));  // solo la correcta pasa
    }

    public function test_registrar_intento_fallido_no_bloquea_antes_del_limite(): void
    {
        $user = User::create([
            'nombre_completo' => 'Juan Pérez',
            'correo'          => 'juan@example.com',
            'password'        => Hash::make('Password123'),
            'rol'             => 'cliente',
        ]);

        // 4 intentos: todavía NO debe bloquearse
        $user->registrarIntentoFallido();
        $user->registrarIntentoFallido();
        $user->registrarIntentoFallido();
        $user->registrarIntentoFallido();

        $this->assertEquals(4, $user->intentos_fallidos);
        $this->assertNull($user->bloqueado_hasta, 'Con 4 intentos la cuenta NO debe bloquearse todavía');
        $this->assertFalse($user->estaBloqueada());
    }

    public function test_ultimo_acceso_formateado_y_campos_de_auditoria(): void
    {
        $user = User::create([
            'nombre_completo' => 'Juan Pérez',
            'correo' => 'juan@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $this->assertSame('Sin registros', $user->ultimo_acceso_formateado);

        $ahora = now();
        $user->ultimo_login_at = $ahora;
        $user->ip_ultimo_login = '192.168.1.100';
        $user->save();

        $this->assertSame($ahora->format('d/m/Y H:i'), $user->ultimo_acceso_formateado);
        $this->assertSame('192.168.1.100', $user->ip_ultimo_login);
    }
}
