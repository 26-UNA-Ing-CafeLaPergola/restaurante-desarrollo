<?php

namespace Tests\Feature\Panel;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitado_es_redirigido_a_login_al_acceder_a_panel(): void
    {
        $this->get('/panel')->assertRedirect('/login');
    }

    public function test_invitado_a_panel_es_redirigido_con_mensaje_neutro_y_no_de_sesion_expirada(): void
    {
        $response = $this->get('/panel');

        $response->assertRedirect('/login');
        $response->assertSessionHas('mensaje', 'Inicia sesión para continuar.');
    }

    public function test_cliente_es_enviado_a_su_espacio_personal(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Panel',
            'correo' => 'panel@restaurante.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $response = $this->actingAs($user)->get('/panel');

        $response->assertRedirect(route('cliente.inicio'));

        $this->get(route('cliente.inicio'))
            ->assertOk()
            ->assertSee('Cliente Panel');
    }
}
