# Guía de Defensa y Demostración Funcional
## Examen II - EIF-401 Ingeniería de Sistemas II (15%)
**Facilitador:** Carlos Felipe Escalante Solano  
**Estudiante:** Tayson  
**Proyecto:** Sistema Web de Gestión Digital para Restaurante (La Pérgola)  
**Módulo:** Gestión de Usuarios, Autenticación y Seguridad

---

## 1. Resumen de la Implementación Aportada (Tu Contribución al Módulo)

Para cumplir con la rúbrica de aporte individual y funcionalidad 100% operativa con migraciones y pruebas, se implementó en la rama `TaysonDeveloper`:

1. **Gestión de Estados de Cuenta y Baja Lógica (`activo` / `inactivo`):**
   - **Migración de Base de Datos:** `2026_11_02_000000_add_activo_to_users_table.php` (cumple con el criterio de cambios controlados en BD).
   - **Modelo `User`:** Métodos `estaActivo()`, atributo casteado a booleano, y protección en autenticación.
   - **Middleware `AsegurarCuentaActiva`:** Cierra la sesión inmediatamente si una cuenta es desactivada en tiempo real.
   - **Controlador `UsuarioController@cambiarEstado`:** Reglas de negocio que impiden desactivar la propia cuenta conectada y protegen la existencia de al menos un administrador activo en el sistema.
2. **Desbloqueo de Cuentas Bloqueadas por Fuerza Bruta:**
   - Visualización del estado `Bloqueada` en la tabla cuando el usuario supera 5 intentos fallidos (`bloqueado_hasta > now()`).
   - Botón directo **Desbloquear** (`UsuarioController@desbloquear`) que reinicia los intentos fallidos a 0 y limpia el timestamp de bloqueo.
3. **Búsqueda Avanzada y Filtros Dinámicos con Paginación:**
   - Búsqueda por término (nombre, correo o teléfono).
   - Filtro por rol (`administrador`, `mesero`, `cocina`, `cliente`).
   - Filtro por estado (`activa`, `inactiva`, `bloqueada`).
   - Estadísticas dinámicas superiores (Total, Activas, Inactivas, Bloqueadas).
4. **Pruebas Automatizadas Unitarias y de Integración (PHPUnit):**
   - `tests/Feature/Admin/UsuarioEstadoTest.php` y actualización de `tests/Unit/UserTest.php`.
5. **Pruebas Automatizadas de Interfaz (Selenium WebDriver):**
   - Suite completa en `pruebas/` con ejecución desatendida y generación de capturas en fallos.

---

## 2. Comandos para Registrar tu Commit en Git

Desde la terminal del proyecto en la rama `TaysonDeveloper`, ejecuta:

```bash
# 1. Verificar estado actual
git status

# 2. Agregar los archivos modificados e implementados
git add app/ config/ database/ resources/ routes/ tests/ pruebas/ scripts/ docs/ Jenkinsfile README.md .gitignore

# 3. Realizar el commit con mensaje semántico convencional
git commit -m "feat: implementar gestion de estado, desbloqueo de cuentas, filtros y suite selenium"

# 4. Subir la rama a GitHub
git push origin TaysonDeveloper
```

### Flujo hacia `develop` para iniciar el Pipeline:
Para que Jenkins detecte el cambio (ya que el pipeline evalúa la rama `develop`):

```bash
# Cambiar a develop y traer cambios actualizados
git checkout develop
git pull origin develop

# Incorporar los cambios de tu rama
git merge --no-ff TaysonDeveloper -m "merge: integrar mejoras de usuarios y estado de cuenta de TaysonDeveloper"

# Subir a develop (esto dispara automáticamente el Poll SCM de Jenkins)
git push origin develop
```

---

## 3. Guía Paso a Paso para la Demostración ante el Profesor (Rúbrica 100 Puntos)

| # | Criterio a Evaluar (Puntos) | Qué Mostrar en Pantalla | Qué Explicar al Profesor |
|---|---|---|---|
| **1** | **Instalación y configuración de Jenkins (5 pts)** | Panel principal de Jenkins (`http://localhost:8080`), configuración del Job tipo *Pipeline* con *Pipeline script from SCM*, plugins instalados (`JUnit`, `Email Extension`, `Timestamper`, `Credentials Binding`). | *"Se instaló Jenkins en Windows como servicio. El pipeline es declarativo y utiliza agentes locales con integración directa a Git, PHP, Composer y Selenium."* |
| **2** | **Actualización automática del repositorio (5 pts)** | Sección *Triggers* del Job con `pollSCM('H/5 * * * *')`. Mostrar en el historial de builds que el build fue disparado por `SCM changes`. | *"Configuramos un sondeo periódico de SCM cada 5 minutos sobre la rama `develop`. Al hacer push de un commit en `develop`, Jenkins lo detecta e inicia el pipeline automáticamente."* |
| **3** | **Pruebas unitarias con PHPUnit (10 pts)** | Etapa 3 del Pipeline en verde. Pestaña **Test Result** de Jenkins mostrando el reporte JUnit generado desde `storage/logs/phpunit-results.xml` con 30+ pruebas aprobadas y 0 fallos. | *"La etapa 3 ejecuta PHPUnit en modo testing con una base de datos de pruebas limpia. Valida autenticación, bloqueo por fuerza bruta, roles, validaciones de formularios y el estado de cuentas."* |
| **4** | **Pruebas funcionales de GUI con Selenium (10 pts)** | Etapa 8 del Pipeline en verde y reporte JUnit de Selenium (`pruebas/reports/phpunit-selenium-results.xml`). Si se ejecuta en modo visible o con capturas, mostrar la carpeta `pruebas/reports/screenshots`. | *"Selenium WebDriver ejecuta pruebas sobre Google Chrome simulando a usuarios reales: login de admin, registro público de cliente, validación de contraseñas, restricciones 403, y creación/desactivación de usuarios."* |
| **5** | **Rutina de envío de correo (5 pts)** | Bloque `post { always { emailext(...) } }` en el `Jenkinsfile`. Mostrar la bandeja de entrada del correo receptor con la notificación. | *"Al finalizar la ejecución, el bloque `post` ejecuta una rutina SMTP con `emailext` enviando un correo al equipo y docente, indistintamente de si el resultado fue exitoso o fallido."* |
| **6** | **Formato y contenido del reporte por correo (5 pts)** | Correo recibido con la tabla HTML: cabecera con color condicional (verde/rojo), número de build, versión procesada, conteo de pruebas unitarias y Selenium, detalle de migraciones y enlace al build. | *"El correo incluye un resumen ejecutivo estructurado en HTML con el estado exacto de cada etapa, el log de migraciones y, en caso de fallo, el extracto del error para rápida resolución."* |
| **7** | **Merge automático controlado a la rama principal (5 pts)** | Etapa 6 de Jenkinsfile e historial de Git (`git log --graph --oneline main`). | *"El merge de `develop` a `main` es condicional: solo ocurre en la etapa 6 después de que PHPUnit y la validación de base de datos fueron 100% aprobadas. Se realiza con `--no-ff` y push autenticado por credencial."* |
| **8** | **Despliegue automatizado de la rama principal (10 pts)** | Etapas 7 y 10. Mostrar los sitios funcionando en `http://127.0.0.1:8091` (Staging) y `http://127.0.0.1:8092` (Producción). Verificación HTTP 200 en `/login`. | *"El artefacto validado se empaqueta en ZIP y se transfiere por FTP mediante un script PowerShell a Staging y Producción. Se ejecutan migraciones y el pipeline comprueba la respuesta HTTP 200."* |
| **9** | **Gestión de cambios en la base de datos (10 pts)** | Etapa 4 de Jenkinsfile: reporte en consola de `migrate:status`, ejecución de `migrate:fresh` en `restaurante_test` y la nueva migración `2026_11_02_000000_add_activo_to_users_table.php`. | *"Jenkins evalúa las migraciones pendientes comparando el estado actual de la base de datos contra el código nuevo. Aplica una migración limpia en la BD de pruebas para asegurar integridad antes de permitir el despliegue."* |
| **10** | **Manejo de errores y detención del pipeline (10 pts)** | Mostrar un build fallido en Jenkins (o provocar uno cambiando una aserción). Verificar que las etapas posteriores (merge, despliegue a producción) quedan abortadas y el correo se envía en rojo con logs adjuntos. | *"Si una prueba unitaria, migración o validación falla, el comando bat retorna código de salida != 0. Jenkins detiene inmediatamente el pipeline impidiendo que código roto llegue a `main` o producción."* |
| **11** | **Seguridad de credenciales y despliegue (5 pts)** | Sección **Credentials** de Jenkins con los IDs: `github-credentials`, `db-test-credentials`, `staging-admin-credentials`, `ftp-staging-credentials`, `ftp-prod-credentials`. Mostrar que el repositorio NO contiene contraseñas en texto plano ni archivos `.env`. | *"Cumplimos con DevSecOps: las contraseñas, tokens y usuarios viven cifrados en el almacén de credenciales de Jenkins y se inyectan en tiempo de ejecución con `withCredentials`. El `.env` está en `.gitignore` y se excluye del artefacto ZIP."* |
| **12** | **Informe técnico, evidencias y análisis de resultados (10 pts)** | Presentar el archivo `docs/INFORME_TECNICO.md` y `docs/CONFIGURACION_JENKINS.md` con su diagrama de arquitectura, tabla de correspondencia y análisis de resultados. | *"Se documentó la arquitectura técnica completa del pipeline, el inventario de pruebas, la matriz de seguridad y las evidencias de ejecución."* |
| **13** | **Defensa y demostración funcional (10 pts)** | Navegar en vivo por el sistema web: login como admin, añadir un usuario, cambiar su estado (desactivar/activar), buscarlo con el filtro dinámico, y demostrar que un usuario desactivado no puede ingresar. | *"El módulo desarrollado está 100% operativo con validaciones de interfaz y servidor, control de acceso por roles y manejo seguro de sesiones."* |

---

## 4. Preguntas Frecuentes del Facilitador y Respuestas Técnicas

**P: ¿Por qué el merge a `main` se realiza en Jenkins y no directamente por el desarrollador?**  
*R: Para garantizar la regla de oro de Integración Continua: la rama `main` (producción) es sagrada y únicamente debe contener código que haya superado automáticamente todas las pruebas unitarias y validaciones de base de datos.*

**P: ¿Qué pasa si la migración de base de datos falla durante la etapa de pruebas?**  
*R: El comando `php artisan migrate:fresh --force --env=testing` devuelve error (`exit 1`), Jenkins aborta inmediatamente el pipeline, cancela el empaquetado, nunca realiza el merge a `main`, no toca staging ni producción, y notifica a los correos registrados con el log del error SQL.*

**P: ¿Cómo protegen los datos sensibles en el despliegue FTP?**  
*R: El script de empaquetado excluye mediante `robocopy /XF` los archivos `.env`, `.env.*`, archivos de prueba, carpetas de control de versiones `.git` y claves. Cada ambiente (staging y producción) posee su propio archivo `.env` configurado localmente en el servidor destino, garantizando aislamiento de secretos.*

**P: ¿Cuál es la diferencia entre las pruebas de PHPUnit y las de Selenium en su flujo?**  
*R: PHPUnit ejecuta pruebas a nivel de código backend (unitarias y feature sobre endpoints HTTP y modelos de Laravel en memoria/BD de test rápida). Selenium actúa como prueba end-to-end (E2E) simulando la experiencia de un usuario real sobre el navegador Chrome contra el entorno desplegado en Staging.*
