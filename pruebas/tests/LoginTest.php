<?php

namespace Pruebas;

class LoginTest extends BaseSeleniumTest
{
    public function test_el_administrador_inicia_sesion_y_llega_a_la_administracion(): void
    {
        $this->iniciarSesionAdministrador();

        $this->assertLaPaginaContiene('Personas y accesos');
    }

    public function test_credenciales_invalidas_muestran_un_mensaje_de_error(): void
    {
        $this->visitar('/login');
        $this->escribir('input[name="correo"]', 'correo.invalido@example.com');
        $this->escribir('input[name="password"]', 'ClaveIncorrecta1');
        $this->hacerClic('button[type="submit"]');

        $this->esperarTexto('Credenciales incorrectas');
        $this->assertLaPaginaContiene('Credenciales incorrectas');
    }

    public function test_login_con_correo_inexistente_muestra_error(): void
    {
        $this->visitar('/login');
        $this->escribir('input[name="correo"]', 'usuario.que.no.existe.nunca@fake-dominio.com');
        $this->escribir('input[name="password"]', 'CualquierClave1');
        $this->hacerClic('button[type="submit"]');

        $this->esperarTexto('Credenciales incorrectas');
        $this->assertLaPaginaContiene('Credenciales incorrectas');
    }

    public function test_un_cliente_puede_registrarse_y_entrar_a_su_espacio(): void
    {
        $correo = 'cliente.selenium.'.date('YmdHis').'@example.com';
        $nombre = 'Cliente Selenium';

        $this->visitar('/registro');
        $this->escribir('input[name="nombre_completo"]', $nombre);
        $this->escribir('input[name="correo"]', $correo);
        $this->escribir('input[name="telefono"]', '8888-7777');
        $this->escribir('input[name="direccion"]', 'Barrio Central');
        $this->escribir('input[name="password"]', 'Cliente1234');
        $this->escribir('input[name="password_confirmation"]', 'Cliente1234');
        $this->hacerClic('button[type="submit"]');

        $this->esperarUrlContiene('/mi-cuenta');
        $this->assertLaPaginaContiene($nombre);
        $this->visitar('/mi-cuenta/perfil');
        $this->assertLaPaginaContiene($correo);
    }

    public function test_el_registro_valida_que_las_contrasenas_coincidan(): void
    {
        $this->visitar('/registro');
        $this->escribir('input[name="nombre_completo"]', 'Cliente Con Error');
        $this->escribir('input[name="correo"]', 'cliente.error.'.date('YmdHis').'@example.com');
        $this->escribir('input[name="password"]', 'Cliente1234');
        $this->escribir('input[name="password_confirmation"]', 'OtraClave1234');
        $this->hacerClic('button[type="submit"]');

        $this->esperarTexto('Las contraseñas no coinciden');
        $this->assertLaPaginaContiene('Las contraseñas no coinciden');
    }

    public function test_un_cliente_no_puede_acceder_a_la_administracion(): void
    {
        $correo = 'cliente.permisos.'.date('YmdHis').'@example.com';

        $this->visitar('/registro');
        $this->escribir('input[name="nombre_completo"]', 'Cliente Sin Permisos');
        $this->escribir('input[name="correo"]', $correo);
        $this->escribir('input[name="password"]', 'Cliente1234');
        $this->escribir('input[name="password_confirmation"]', 'Cliente1234');
        $this->hacerClic('button[type="submit"]');
        $this->esperarUrlContiene('/mi-cuenta');

        $this->visitar('/admin/usuarios');

        $texto = strtolower($this->textoVisible());
        $this->assertTrue(
            str_contains($texto, '403') || str_contains($texto, 'forbidden') || str_contains($texto, 'prohibido'),
            'Un cliente no debería poder acceder a la administración de usuarios.'
        );
    }
}
