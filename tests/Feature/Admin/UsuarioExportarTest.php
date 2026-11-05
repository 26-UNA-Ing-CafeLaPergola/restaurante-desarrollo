<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioExportarTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(string $correo, string $rol, bool $activo = true, string $nombre = ''): User
    {
        return User::create([
            'nombre_completo' => $nombre ?: ucfirst($rol).' de Prueba',
            'correo' => $correo,
            'password' => Hash::make('Password123'),
            'rol' => $rol,
            'activo' => $activo,
            'telefono' => '8888-0000',
            'direccion' => 'San José, Costa Rica',
        ]);
    }

    public function test_administrador_puede_exportar_listado_completo_a_csv(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador', true, 'Administrador General');
        $mesero = $this->crearUsuario('mesero@restaurante.com', 'mesero', true, 'Mesero Juan');

        $response = $this->actingAs($admin)->get(route('admin.usuarios.exportar'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $disposition = (string) $response->headers->get('Content-Disposition');
        $this->assertTrue(
            str_contains($disposition, 'attachment; filename="usuarios_pergola_') ||
            str_contains($disposition, 'attachment; filename=usuarios_pergola_'),
            'El encabezado Content-Disposition no contiene el nombre de archivo esperado: '.$disposition
        );

        $contenido = $response->streamedContent();

        $this->assertStringContainsString('Nombre Completo', $contenido);
        $this->assertStringContainsString('Correo Electrónico', $contenido);
        $this->assertStringContainsString('Último Acceso', $contenido);
        $this->assertStringContainsString('Administrador General', $contenido);
        $this->assertStringContainsString('mesero@restaurante.com', $contenido);
    }

    public function test_exportacion_csv_respeta_filtros_de_rol_y_busqueda(): void
    {
        $admin = $this->crearUsuario('admin@restaurante.com', 'administrador', true, 'Admin');
        $mesero = $this->crearUsuario('carlos.mesero@restaurante.com', 'mesero', true, 'Carlos Mesero');
        $cocina = $this->crearUsuario('maria.cocina@restaurante.com', 'cocina', true, 'María Cocina');

        // Filtro por rol
        $responseRol = $this->actingAs($admin)->get(route('admin.usuarios.exportar', ['rol' => 'mesero']));
        $contenidoRol = $responseRol->streamedContent();

        $this->assertStringContainsString('carlos.mesero@restaurante.com', $contenidoRol);
        $this->assertStringNotContainsString('maria.cocina@restaurante.com', $contenidoRol);

        // Filtro por búsqueda
        $responseBuscar = $this->actingAs($admin)->get(route('admin.usuarios.exportar', ['buscar' => 'María']));
        $contenidoBuscar = $responseBuscar->streamedContent();

        $this->assertStringContainsString('maria.cocina@restaurante.com', $contenidoBuscar);
        $this->assertStringNotContainsString('carlos.mesero@restaurante.com', $contenidoBuscar);
    }

    public function test_usuarios_no_administradores_reciben_403_al_exportar(): void
    {
        foreach (['mesero', 'cocina', 'cliente'] as $rol) {
            $user = $this->crearUsuario($rol.'@restaurante.com', $rol);

            $this->actingAs($user)
                ->get(route('admin.usuarios.exportar'))
                ->assertForbidden();
        }
    }

    public function test_invitado_es_redirigido_a_login_al_intentar_exportar(): void
    {
        $this->get(route('admin.usuarios.exportar'))
            ->assertRedirect('/login');
    }
}
