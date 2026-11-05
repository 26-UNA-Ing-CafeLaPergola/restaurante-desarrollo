<?php

namespace Pruebas;

use Facebook\WebDriver\WebDriverBy;

class UsuarioAdminTest extends BaseSeleniumTest
{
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
        $this->assertStringContainsString($nombre, $this->esperarElemento('[data-correo="'.$correo.'"]')->getText());
        $this->assertStringContainsString('Activa', $this->esperarElemento('[data-correo="'.$correo.'"]')->getText());

        $this->esperarElemento('[data-correo="'.$correo.'"]')
             ->findElement(WebDriverBy::cssSelector('[data-testid="btn-estado"]'))->click();
        $this->esperarTexto('se desactivó correctamente');

        $this->buscarUsuario($correo);
        $this->assertStringContainsString('Inactiva', $this->esperarElemento('[data-correo="'.$correo.'"]')->getText());

        $this->esperarElemento('[data-correo="'.$correo.'"]')
             ->findElement(WebDriverBy::cssSelector('[data-testid="btn-estado"]'))->click();
        $this->esperarTexto('se activó correctamente');

        $this->buscarUsuario($correo);
        $this->assertStringContainsString('Activa', $this->esperarElemento('[data-correo="'.$correo.'"]')->getText());

        $this->esperarElemento('[data-correo="'.$correo.'"]')
             ->findElement(WebDriverBy::cssSelector('button.button-danger'))->click();

        try {
            $this->driver->switchTo()->alert()->accept();
        } catch (\Throwable $e) {
            // Algunos navegadores cierran el diálogo automáticamente.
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
