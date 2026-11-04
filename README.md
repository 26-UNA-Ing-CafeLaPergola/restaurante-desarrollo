# Sistema Web de Gestión Digital para Restaurante · La Pérgola

Aplicación PHP con Laravel 10 para la administración de usuarios y accesos de un
café-restaurante. El proyecto incluye un flujo completo de integración y entrega
continua (CI/CD) implementado con Jenkins, pruebas unitarias con PHPUnit y
pruebas funcionales de interfaz con Selenium WebDriver.

## Módulo implementado

El módulo de **usuarios, autenticación y administración** incluye:

- Registro público de clientes con validaciones y contraseña segura.
- Inicio de sesión con bloqueo temporal después de cinco intentos fallidos.
- Recuperación automática del contador de intentos al iniciar sesión.
- Administración de usuarios para el rol `administrador`.
- Creación, edición y eliminación de cuentas internas.
- **Nuevo:** activación y desactivación de cuentas sin eliminarlas.
- **Nuevo:** búsqueda por nombre, correo o teléfono.
- **Nuevo:** filtros por rol y por estado (activa/inactiva).
- **Nuevo:** paginación del listado de usuarios.
- **Nuevo:** registro y auditoría del último inicio de sesión (`ultimo_login_at` e `ip_ultimo_login`).
- **Nuevo:** exportación completa y filtrada de usuarios a formato CSV compatible con Excel.
- Protección para no desactivar la propia cuenta ni al último administrador activo.
- Las cuentas desactivadas no pueden iniciar sesión.

## Requisitos

- PHP 8.1 o superior (probado con PHP 8.2.12).
- Composer 2.
- MySQL o MariaDB.
- Node.js y npm (solo si se compilan los assets con Vite).
- Google Chrome y Selenium Server 4 para las pruebas funcionales.
- Jenkins con los plugins `Git`, `JUnit`, `Email Extension` y `Timestamper`.

## Instalación local

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Configure la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurante
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database

ADMIN_CORREO=admin@restaurante.com
ADMIN_PASSWORD=Admin1234
```

Después ejecute:

```bash
php artisan migrate --seed
php artisan serve
```

La aplicación queda disponible en `http://127.0.0.1:8000`.

## Pruebas unitarias y funcionales (Laravel / PHPUnit)

Cree la base de datos de pruebas:

```sql
CREATE DATABASE restaurante_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ejecute la suite:

```bash
php vendor/bin/phpunit --configuration phpunit.xml
```

La configuración genera el reporte JUnit en
`storage/logs/phpunit-results.xml`, que Jenkins publica en la etapa de pruebas.

Cobertura actual del módulo:

- Registro de clientes, validaciones y asignación forzada del rol.
- Inicio de sesión, credenciales inválidas, bloqueo y cuentas desactivadas.
- Creación, edición, eliminación y control de acceso por rol.
- Búsqueda y filtros del listado de usuarios.
- Activación/desactivación y reglas de protección del último administrador.
- Registro de fecha e IP de último inicio de sesión.
- Exportación del listado de usuarios a formato CSV respetando filtros y control de acceso.

## Pruebas funcionales con Selenium

La suite vive en la carpeta [`pruebas`](pruebas/README.md) y utiliza
`php-webdriver` + PHPUnit. Selenium Server se inicia automáticamente si el
puerto `4444` no está escuchando.

Requisitos:

- Google Chrome instalado.
- Java en el `PATH`.
- Selenium Server 4 en `C:\selenium\selenium-server-4.51.0.jar`
  (o defina `SELENIUM_JAR` con otra ruta).

Ejecución manual contra un ambiente de staging:

```powershell
$env:BASE_URL = 'http://127.0.0.1:8091'
$env:ADMIN_CORREO = 'admin@restaurante.com'
$env:ADMIN_PASSWORD = 'Admin1234'
cd pruebas
.\ejecutar-pruebas.bat
```

El resultado JUnit se genera en
`pruebas/reports/phpunit-selenium-results.xml` y las capturas de pantalla de las
pruebas fallidas en `pruebas/reports/screenshots/`.

## Pipeline de Jenkins

El archivo [`Jenkinsfile`](Jenkinsfile) define las siguientes etapas:

1. **Obtener código** de la rama `develop`.
2. **Preparar entorno** y ejecutar `composer validate` / `composer install`.
3. **Pruebas unitarias** con PHPUnit y publicación del reporte JUnit.
4. **Gestión de base de datos**: migraciones pendientes, `migrate:fresh` y
   validación de integridad en `restaurante_test`.
5. **Empaquetado** del artefacto `artefactos/restaurante_build_<n>.zip`.
6. **Merge controlado** de `develop` hacia `main` cuando todas las pruebas pasan.
7. **Despliegue en staging** por FTP, migraciones y verificación HTTP.
8. **Pruebas funcionales con Selenium** contra staging.
9. **Evaluación de resultados** y autorización automática o manual.
10. **Despliegue en producción** del mismo artefacto validado, migraciones y
    verificación HTTP.

Si una etapa crítica falla, Jenkins detiene el pipeline y no publica en
producción. Al finalizar se envía un correo HTML con el resumen, los resultados
de las pruebas, las migraciones aplicadas y el enlace a la ejecución.

### Credenciales requeridas en Jenkins

| ID | Tipo | Contenido |
| --- | --- | --- |
| `github-credentials` | Usuario y contraseña | Usuario de GitHub y token con permiso de escritura |
| `db-test-credentials` | Usuario y contraseña | Usuario de MySQL para `restaurante_test` |
| `db-staging-credentials` | Usuario y contraseña | Usuario de MySQL para `restaurante_staging` |
| `staging-admin-credentials` | Usuario y contraseña | Correo y contraseña del administrador de staging |
| `ftp-staging-credentials` | Usuario y contraseña | Usuario FTP del ambiente de pruebas |
| `ftp-prod-credentials` | Usuario y contraseña | Usuario FTP de producción |

Las contraseñas nunca se escriben en el `Jenkinsfile`; se inyectan con
`withCredentials` y el script de despliegue las lee desde variables de entorno.

### Despliegue FTP

El despliegue utiliza [`scripts/desplegar-ftp.ps1`](scripts/desplegar-ftp.ps1),
basado en `FtpWebRequest` de .NET. No requiere el plugin *Publish over FTP*.
Sube recursivamente el contenido de `build/`, crea los directorios remotos y
omite por seguridad cualquier archivo `.env` o `.env.*`.

Variables configuradas en el `Jenkinsfile`:

```groovy
FTP_STAGING_URL = 'ftp://127.0.0.1'
FTP_PROD_URL    = 'ftp://127.0.0.1'
FTP_STAGING_DIR = '/staging'
FTP_PROD_DIR    = '/produccion'
FTP_USE_SSL     = 'false'
```

Cambie `FTP_USE_SSL` a `true` si el servidor usa FTPS.

### Notificaciones por correo

Configure el servidor SMTP en **Administrar Jenkins → Configurar el sistema →
Correo electrónico** y ajuste la lista de destinatarios en la variable
`NOTIFY_LIST` del `Jenkinsfile`. Separe los correos con comas para incluir a
todo el equipo y al profesor.

## Documentación adicional

- [Informe técnico y análisis de resultados](docs/INFORME_TECNICO.md)
- [Guía de configuración de Jenkins](docs/CONFIGURACION_JENKINS.md)
- [Documentación de las pruebas Selenium](pruebas/README.md)

## Estructura relevante

```text
app/Http/Controllers/Admin/UsuarioController.php   Administración y filtros
app/Http/Controllers/Auth/LoginController.php      Autenticación y bloqueo
app/Models/User.php                                Modelo y reglas de cuenta
database/migrations/                               Control de cambios de BD
resources/views/admin/usuarios/                    Interfaz de administración
tests/                                             Pruebas PHPUnit
pruebas/                                           Pruebas Selenium
scripts/desplegar-ftp.ps1                          Despliegue FTP
Jenkinsfile                                        Pipeline CI/CD
```
