# Informe técnico · Examen II Ingeniería de Sistemas II

## 1. Descripción del proyecto

El proyecto es un sistema web de gestión para el café-restaurante **La Pérgola**,
desarrollado en PHP 8 con Laravel 10 y MySQL/MariaDB. El módulo implementado
corresponde a la gestión de usuarios, autenticación y administración de cuentas.

Además del CRUD de usuarios, el módulo incorpora:

- Registro público de clientes.
- Inicio de sesión con bloqueo temporal por intentos fallidos.
- Roles `administrador`, `mesero`, `cocina` y `cliente`.
- Activación y desactivación de cuentas (baja lógica).
- Búsqueda por nombre, correo o teléfono.
- Filtros por rol y estado, con paginación.
- Protección del último administrador activo y de la propia cuenta.

## 2. Objetivo del flujo CI/CD

Automatizar la validación, empaquetado, despliegue y notificación de cada cambio
registrado en Git, evitando que una versión defectuosa llegue a producción. El
pipeline se define en el archivo `Jenkinsfile` y se ejecuta sobre la rama
`develop`; la rama `main` se actualiza únicamente cuando todas las validaciones
son satisfactorias.

## 3. Arquitectura del pipeline

```text
Commit en develop
      │
      ▼
1. Checkout de Jenkins
      │
      ▼
2. Composer validate + composer install + .env.testing
      │
      ▼
3. PHPUnit (unitarias y de integración) ──► reporte JUnit
      │
      ▼
4. Migraciones: estado en staging + migrate:fresh en restaurante_test
      │
      ▼
5. Empaquetado del artefacto ZIP (sin .env, tests ni archivos de CI)
      │
      ▼
6. Merge controlado develop → main
      │
      ▼
7. Despliegue FTP en staging + migraciones + verificación HTTP
      │
      ▼
8. Selenium WebDriver contra staging ──► reporte JUnit + capturas
      │
      ▼
9. Evaluación y autorización (automática o manual)
      │
      ▼
10. Despliegue FTP en producción del mismo artefacto + migraciones
      │
      ▼
Correo HTML con el resumen de la ejecución
```

## 4. Correspondencia con los criterios de evaluación

| Criterio | Implementación | Evidencia sugerida |
| --- | --- | --- |
| 1. Instalación y configuración de Jenkins | Jenkins local con pipeline declarativo, plugins Git, JUnit, Email Extension y Timestamper | Captura de la configuración global y del job |
| 2. Actualización automática del repositorio | Etapa 1 con `git branch: 'develop'` y `pollSCM('H/5 * * * *')` | Captura del *Poll SCM* y del build disparado por cambio |
| 3. Pruebas unitarias con PHPUnit | Etapas 2 y 3, reporte `storage/logs/phpunit-results.xml` | Captura de la etapa y del reporte JUnit |
| 4. Pruebas funcionales con Selenium | Carpeta `pruebas/`, ejecución en etapa 8, capturas de fallos | Captura del reporte y de las capturas PNG |
| 5. Rutina de envío de correo | Bloque `post { always { emailext(...) } }` | Captura de un correo recibido |
| 6. Formato y contenido del reporte | Correo HTML con versión, pruebas, migraciones, despliegues y errores | Captura del cuerpo del correo |
| 7. Merge automático a la rama principal | Etapa 6 con `git merge --no-ff develop` y `git push main` | Historial de Git con el merge de Jenkins |
| 8. Despliegue automatizado de main | Etapa 10 con el mismo artefacto validado en staging | Captura de la etapa y del sitio en producción |
| 9. Gestión de cambios en la base de datos | Etapa 4 con `migrate:status`, `migrate:fresh` y migración `add_activo_to_users_table` | Captura del estado de migraciones |
| 10. Manejo de errores y detención | `bat` falla con código distinto de cero y la etapa 9 ejecuta `error(...)` | Build fallido con la etapa detenida |
| 11. Seguridad de credenciales y despliegue | `withCredentials`, variables de entorno, `.env` excluido del artefacto y del FTP | Captura de credenciales configuradas (sin mostrar valores) |
| 12. Informe técnico y evidencias | Este documento, README y reportes JUnit | Documento y repositorio |
| 13. Defensa y demostración | Pipeline completo y sitio funcional | Demostración en vivo |

## 5. Gestión de cambios en la base de datos

Las migraciones se versionan en `database/migrations/`. El pipeline:

1. Consulta el estado de las migraciones contra la base de datos de staging.
2. Aplica todas las migraciones desde cero en `restaurante_test` con
   `php artisan migrate:fresh --force`.
3. Verifica el estado final con `migrate:status`.
4. Aplica las migraciones autorizadas en staging y producción durante el
   despliegue.

La mejora del módulo incorpora la migración:

```text
2026_11_02_000000_add_activo_to_users_table.php
```

Esta migración agrega la columna `activo` (booleana, por defecto `true`) e índice
para los filtros por estado. Su método `down()` permite revertir el cambio.

## 6. Pruebas automatizadas

### PHPUnit

La suite de Laravel cubre:

- Unitarias del modelo `User` (hash de contraseña, roles, bloqueo, estado).
- Registro de clientes y validaciones.
- Inicio de sesión, credenciales inválidas, bloqueo y cuentas desactivadas.
- Administración de usuarios y control de acceso.
- Búsqueda, filtros por rol/estado y activación/desactivación.

Resultado de la última ejecución local:

```text
OK (30 tests, 138 assertions)
```

Comando:

```bash
php vendor/bin/phpunit --configuration phpunit.xml
```

### Selenium WebDriver

La carpeta `pruebas/` contiene siete pruebas funcionales:

- Inicio de sesión del administrador.
- Credenciales inválidas.
- Registro de un cliente y acceso a su espacio.
- Validación de contraseñas en el registro.
- Control de acceso de un cliente a la administración.
- Ciclo completo de usuario: crear, buscar, desactivar, activar y eliminar.
- Filtros por rol y búsqueda sin resultados.

El runner `pruebas/ejecutar-pruebas.bat` instala dependencias, inicia Selenium
Server si es necesario, ejecuta PHPUnit y detiene el servidor al finalizar.

Resultado de la última ejecución local contra `http://127.0.0.1:8091`:

```text
OK (7 tests, 16 assertions)
```

## 7. Seguridad

- Las credenciales se administran con el almacén de Jenkins y se inyectan con
  `withCredentials`; no se escriben en el repositorio.
- El script FTP lee usuario y contraseña desde variables de entorno, no desde la
  línea de comandos.
- Los archivos `.env` y `.env.*` se excluyen del artefacto y del despliegue FTP.
- Las contraseñas se almacenan con `Hash::make` (bcrypt).
- El rol del registro público siempre se fuerza a `cliente`.
- Las cuentas desactivadas no pueden autenticarse.
- Se valida que el correo sea único y que la contraseña tenga letra y número.

## 8. Manejo de errores

Cada etapa crítica ejecuta comandos que devuelven un código de salida distinto
de cero cuando fallan. Jenkins detiene el pipeline en ese punto. La etapa 9
consolida el estado de las pruebas, migraciones, empaquetado, merge, staging y
Selenium; si falta alguna aprobación, se ejecuta `error(...)` y no se publica en
producción. El correo final incluye las últimas líneas del registro cuando el
resultado no es exitoso.

## 9. Evidencias para la entrega

Se recomienda adjuntar o incluir en la presentación:

1. Captura del job de Jenkins configurado con el repositorio y *Poll SCM*.
2. Captura de una ejecución exitosa con todas las etapas en verde.
3. Captura del reporte JUnit de PHPUnit.
4. Captura del reporte JUnit y de las capturas de Selenium.
5. Captura del historial de Git mostrando el merge a `main`.
6. Captura del sitio desplegado en staging y producción.
7. Captura del correo de notificación.
8. Captura de una ejecución fallida donde el pipeline se detiene antes de
   producción.
9. Captura de las credenciales configuradas (sin revelar valores).
10. Este informe y el `README.md` del repositorio.

## 10. Análisis de resultados

El flujo demuestra que Jenkins puede actuar como coordinador del proceso: obtiene
el código de `develop`, valida dependencias y estilo, ejecuta pruebas, controla
las migraciones, empaqueta un artefacto reproducible, actualiza `main`, publica en
staging, valida la interfaz con Selenium y solo entonces autoriza producción. La
separación entre staging y producción permite detectar errores funcionales antes
de afectar a los usuarios finales, mientras que los reportes JUnit y el correo
facilitan la trazabilidad y la toma de decisiones.
