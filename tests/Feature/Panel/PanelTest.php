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

    public function test_panel_muestra_nombre_y_rol_del_usuario(): void
    {
        $user = User::create([
            'nombre_completo' => 'Cliente Panel',
            'correo' => 'panel@restaurante.com',
            'password' => Hash::make('Password123'),
            'rol' => 'cliente',
        ]);

        $response = $this->actingAs($user)->get('/panel');

        $response->assertOk();
        $response->assertSee('Cliente Panel');
    }
}
