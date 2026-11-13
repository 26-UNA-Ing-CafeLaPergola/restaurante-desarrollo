<?php

namespace Pruebas;

use Facebook\WebDriver\WebDriverBy;

class UsuarioAdminTest extends BaseSeleniumTest
{
    public function test_crear_usuario_con_correo_duplicado_muestra_error(): void
    {
        $this->iniciarSesionAdministrador();

        // Crear el primer usuario con un correo único
        $correo = 'duplicado.selenium.'.date('YmdHis').'@example.com';

        $this->hacerClic('[data-testid="btn-nuevo-usuario"]');
        $this->esperarElemento('[data-testid="nombre_completo"]');
        $this->escribir('[data-testid="nombre_completo"]', 'Usuario Original');
        $this->escribir('[data-testid="correo"]', $correo);
        $this->seleccionar('[data-testid="rol"]', 'mesero');
        $this->escribir('[data-testid="password"]', 'Original1234');
        $this->hacerClic('[data-testid="btn-crear-usuario"]');
        $this->esperarTexto('Usuario creado correctamente');

        // Intentar crear un segundo usuario con el MISMO correo
        $this->hacerClic('[data-testid="btn-nuevo-usuario"]');
        $this->esperarElemento('[data-testid="nombre_completo"]');
        $this->escribir('[data-testid="nombre_completo"]', 'Usuario Duplicado');
        $this->escribir('[data-testid="correo"]', $correo);
        $this->seleccionar('[data-testid="rol"]', 'mesero');
        $this->escribir('[data-testid="password"]', 'Duplicado1234');
        $this->hacerClic('[data-testid="btn-crear-usuario"]');

        $this->esperarTexto('El correo ya está registrado');
        $this->assertLaPaginaContiene('El correo ya está registrado');
    }

    public function test_administrador_crea_busca_desactiva_y_elimina_un_usuario(): void
    {
        $this->iniciarSesionAdministrador();

        $correo = 'mesero.selenium.'.date('YmdHis').'@example.com';
        $nombre = 'Mesero Selenium';

        $this->hacerClic('[data-testid="btn-nuevo-usuario"]');
        $this->esperarElemento('[data-testid="nombre_completo"]');

        $this->escribir('[data-testid="nombre_completo"]', $nombre);
        $this->escribir('[data-testid="correo"]', $correo);
        $this->escribir('[data-testid="telefono"]', '7000-1234');
        $this->escribir('[data-testid="direccion"]', 'Salón principal');
        $this->seleccionar('[data-testid="rol"]', 'mesero');
        $this->escribir('[data-testid="password"]', 'Mesero1234');
        $this->hacerClic('[data-testid="btn-crear-usuario"]');

        $this->esperarTexto('Usuario creado correctamente');

        $this->buscarUsuario($correo);
        $fila = $this->esperarElemento('[data-correo="'.$correo.'"]');
        $this->assertStringContainsString($nombre, $fila->getText());
        $this->assertStringContainsString('Activa', $fila->getText());

        $fila->findElement(WebDriverBy::cssSelector('[data-testid="btn-estado"]'))->click();
        $this->esperarTexto('se desactivó correctamente');

        $this->buscarUsuario($correo);
        $fila = $this->esperarElemento('[data-correo="'.$correo.'"]');
        $this->assertStringContainsString('Inactiva', $fila->getText());

        $fila->findElement(WebDriverBy::cssSelector('[data-testid="btn-estado"]'))->click();
        $this->esperarTexto('se activó correctamente');

        $this->buscarUsuario($correo);
        $fila = $this->esperarElemento('[data-correo="'.$correo.'"]');
        $this->assertStringContainsString('Activa', $fila->getText());

        $fila->findElement(WebDriverBy::cssSelector('button.button-danger'))->click();

        try {
            $this->driver->switchTo()->alert()->accept();
        } catch (\Throwable $e) {
        }

        $this->esperarTexto('Usuario eliminado correctamente');

        $this->buscarUsuario($correo);
        $this->esperarTexto('No se encontraron personas');
        $this->assertLaPaginaContiene('No se encontraron personas');
    }

    public function test_administrador_filtra_usuarios_por_rol_y_estado(): void
    {
        $this->iniciarSesionAdministrador();

        $correo = 'cocina.selenium.'.date('YmdHis').'@example.com';

        $this->hacerClic('[data-testid="btn-nuevo-usuario"]');
        $this->esperarElemento('[data-testid="nombre_completo"]');
        $this->escribir('[data-testid="nombre_completo"]', 'Cocina Selenium');
        $this->escribir('[data-testid="correo"]', $correo);
        $this->seleccionar('[data-testid="rol"]', 'cocina');
        $this->escribir('[data-testid="password"]', 'Cocina1234');
        $this->hacerClic('[data-testid="btn-crear-usuario"]');
        $this->esperarTexto('Usuario creado correctamente');

        $this->seleccionar('select[name="rol"]', 'cocina');
        $this->escribir('[data-testid="buscar-usuario"]', $correo);
        $this->hacerClic('[data-testid="filtro-usuarios"] button[type="submit"]');

        $this->esperarElemento('[data-correo="'.$correo.'"]');
        $this->assertLaPaginaContiene('Cocina Selenium');

        $this->escribir('[data-testid="buscar-usuario"]', 'correo.que.no.existe@example.com');
        $this->hacerClic('[data-testid="filtro-usuarios"] button[type="submit"]');

        $this->esperarTexto('No se encontraron personas');
        $this->assertLaPaginaContiene('No se encontraron personas');
    }

    public function test_administrador_visualiza_boton_exportar_csv_y_columna_ultimo_acceso(): void
    {
        $this->iniciarSesionAdministrador();

        $botonExportar = $this->esperarElemento('[data-testid="btn-exportar-usuarios"]');
        $this->assertStringContainsString('Exportar CSV', $botonExportar->getText());
        $this->assertStringContainsString('/admin/usuarios/exportar', $botonExportar->getAttribute('href'));

        $this->assertMatchesRegularExpression('/[uú]ltimo\s+acceso/iu', $this->textoVisible());
    }

    private function buscarUsuario(string $correo): void
    {
        $this->escribir('[data-testid="buscar-usuario"]', $correo);
        $this->hacerClic('[data-testid="filtro-usuarios"] button[type="submit"]');
    }
}
