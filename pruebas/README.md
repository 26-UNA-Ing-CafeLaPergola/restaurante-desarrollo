# Pruebas funcionales con Selenium WebDriver

Suite independiente de pruebas de interfaz para el sistema de restaurante. Usa
PHPUnit y `php-webdriver/webdriver`, y se ejecuta contra un ambiente ya
desplegado.

## Requisitos

- PHP 8.1 o superior.
- Composer.
- Google Chrome.
- Java en el `PATH`.
- Selenium Server 4 en `C:\selenium\selenium-server-4.51.0.jar` o en la ruta
  indicada por `SELENIUM_JAR`.

## Variables de entorno

| Variable | Valor por defecto | Descripción |
| --- | --- | --- |
| `BASE_URL` | `http://127.0.0.1:8091` | URL del ambiente a probar |
| `SELENIUM_URL` | `http://127.0.0.1:4444` | URL del Selenium Server |
| `SELENIUM_JAR` | `C:\selenium\selenium-server-4.51.0.jar` | Ruta del servidor de Selenium |
| `ADMIN_CORREO` | — | Correo del administrador de staging |
| `ADMIN_PASSWORD` | — | Contraseña del administrador de staging |

Las pruebas de administración se omiten si `ADMIN_CORREO` o `ADMIN_PASSWORD` no
están definidos.

## Ejecución

```powershell
$env:BASE_URL = 'http://127.0.0.1:8091'
$env:ADMIN_CORREO = 'admin@restaurante.com'
$env:ADMIN_PASSWORD = 'Admin1234'
.\ejecutar-pruebas.bat
```

El script:

1. Instala las dependencias de Composer.
2. Inicia Selenium Server si el puerto `4444` no responde.
3. Ejecuta PHPUnit con reporte JUnit.
4. Detiene el Selenium Server que haya iniciado.
5. Guarda capturas de las pruebas fallidas.

## Reportes

- `reports/phpunit-selenium-results.xml`: reporte JUnit que Jenkins publica.
- `reports/screenshots/`: capturas de pantalla de las pruebas fallidas.
- `reports/selenium-server.out.log` y `selenium-server.err.log`: registros del
  servidor iniciado por el script.

## Casos cubiertos

- Inicio de sesión del administrador.
- Mensaje de error con credenciales inválidas.
- Registro de un cliente y acceso a su espacio personal.
- Validación de contraseñas que no coinciden.
- Control de acceso: un cliente no puede entrar a la administración.
- Creación, búsqueda, desactivación, activación y eliminación de usuarios.
- Filtros por rol y búsqueda sin resultados.

## Ejecución directa con PHPUnit

Si Selenium Server ya está iniciado:

```powershell
composer install
php vendor\bin\phpunit --configuration phpunit.xml --junitxml=reports\phpunit-selenium-results.xml
```
