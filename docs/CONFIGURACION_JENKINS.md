# Guía de configuración de Jenkins

Esta guía describe la configuración necesaria para ejecutar el `Jenkinsfile` en
Windows con XAMPP, MySQL/MariaDB, Selenium Server y un servidor FTP local.

## 1. Plugins

Verifique en **Administrar Jenkins → Plugins** que estén instalados:

- Git
- JUnit
- Email Extension (`email-ext`)
- Timestamper
- Credentials Binding
- Pipeline / Workflow Aggregator

El script `scripts/desplegar-ftp.ps1` usa `FtpWebRequest` de .NET, por lo que
**no es necesario** instalar el plugin *Publish over FTP*.

## 2. Herramientas en el PATH del servicio

El `Jenkinsfile` define la variable `PATH` con estas rutas:

```text
C:\Program Files\Git\cmd
C:\xampp-windows-x64-8.2.12-0-VS16\xampp\php
C:\ProgramData\ComposerSetup\bin
```

Ajuste esas rutas si su instalación es diferente. El servicio de Jenkins debe
poder ejecutar `git`, `php`, `composer`, `java`, `powershell` y `robocopy`.

Compruebe desde **Administrar Jenkins → Nodos → Built-In Node → Script Console**:

```groovy
println "git --version".execute().text
println "php -v".execute().text
println "composer --version".execute().text
println "java -version".execute().text
```

## 3. Bases de datos

Cree las bases de datos de pruebas y staging:

```sql
CREATE DATABASE restaurante_test
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE DATABASE restaurante_staging
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Producción puede usar otra base de datos administrada por el `.env` del servidor.

## 4. Credenciales

Cree las credenciales en **Administrar Jenkins → Credenciales → System →
Global credentials → Add Credentials** con los identificadores exactos:

| ID | Tipo | Uso |
| --- | --- | --- |
| `github-credentials` | Username with password | Usuario de GitHub y token con permiso `repo` |
| `db-test-credentials` | Username with password | Conexión a `restaurante_test` |
| `db-staging-credentials` | Username with password | Conexión a `restaurante_staging` |
| `staging-admin-credentials` | Username with password | Correo y contraseña del administrador de staging |
| `ftp-staging-credentials` | Username with password | Usuario FTP de staging |
| `ftp-prod-credentials` | Username with password | Usuario FTP de producción |

El usuario de `staging-admin-credentials` debe ser el correo del administrador y
la contraseña debe coincidir con `ADMIN_PASSWORD` del `.env` de staging.

## 5. Servidor FTP

El despliegue sube la carpeta `build/` a:

```text
ftp://127.0.0.1/staging
ftp://127.0.0.1/produccion
```

Configure un servidor FTP (IIS FTP, FileZilla Server u otro) cuyo directorio raíz
sea `C:\ftp`. Debe permitir crear directorios y escribir archivos.

Si utiliza FTPS, cambie en el `Jenkinsfile`:

```groovy
FTP_USE_SSL = 'true'
```

## 6. Sitios web de staging y producción

El pipeline verifica:

```text
http://127.0.0.1:8091/login
http://127.0.0.1:8092/login
```

Puede usar dos hosts virtuales de Apache con `DocumentRoot` en
`C:/ftp/staging/public` y `C:/ftp/produccion/public`, o dos servidores distintos.

Cada ambiente debe tener su propio archivo `.env` en el servidor. Ese archivo no
se sube por FTP y no forma parte del artefacto.

## 7. Selenium Server

Verifique que Java esté disponible y que exista:

```text
C:\selenium\selenium-server-4.51.0.jar
```

El script `pruebas/scripts/ejecutar-selenium.ps1` inicia el servidor
automáticamente si el puerto `4444` no está escuchando:

```powershell
java -jar C:\selenium\selenium-server-4.51.0.jar standalone --port 4444
```

Si el archivo está en otra ruta, defina `SELENIUM_JAR` en el `Jenkinsfile`.

## 8. Correo electrónico

En **Administrar Jenkins → Configurar el sistema → Correo electrónico**:

1. Configure el servidor SMTP, puerto y credenciales.
2. Use **Test configuration by sending test e-mail**.
3. Ajuste la variable `NOTIFY_LIST` del `Jenkinsfile` con los correos del equipo
   y del profesor, separados por comas.

Ejemplo:

```groovy
NOTIFY_LIST = 'persona1@est.una.ac.cr,persona2@est.una.ac.cr,profesor@una.ac.cr'
```

## 9. Crear el job

1. **New Item → Pipeline → nombre del job**.
2. En **Pipeline → Definition** seleccione `Pipeline script from SCM`.
3. SCM: `Git`.
4. Repository URL:
   `https://github.com/26-UNA-Ing-CafeLaPergola/restaurante-desarrollo.git`
5. Credentials: `github-credentials`.
6. Branch Specifier: `*/develop`.
7. Script Path: `Jenkinsfile`.
8. Guarde y ejecute **Build Now**.

El `Jenkinsfile` ya incluye `pollSCM('H/5 * * * *')`, por lo que Jenkins revisará
la rama `develop` cada cinco minutos y lanzará el pipeline cuando detecte un
commit nuevo.

## 10. Orden recomendado para la primera ejecución

1. Verifique que MySQL esté iniciado.
2. Inicie el servidor FTP y confirme que `C:\ftp\staging` y
   `C:\ftp\produccion` existen.
3. Inicie Apache con los hosts virtuales en los puertos `8091` y `8092`.
4. Confirme que Selenium Server responde en `http://127.0.0.1:4444`.
5. Ejecute el pipeline manualmente.
6. Revise el reporte JUnit y el correo de notificación.

## 11. Problemas frecuentes

- **`phpunit` no encontrado:** ejecute `composer install` y revise el `PATH`.
- **Error de conexión MySQL:** confirme el puerto `3306` y las credenciales.
- **Selenium no conecta:** revise Java, el puerto `4444` y `SELENIUM_JAR`.
- **FTP falla con 530:** valide usuario y contraseña del servidor FTP.
- **FTP falla con 550 al crear carpetas:** el usuario no tiene permisos de
  escritura sobre el directorio raíz.
- **El merge a `main` falla:** el token de GitHub debe tener permiso de escritura
  y la rama `main` debe existir.
- **El correo no llega:** revise la configuración SMTP y la carpeta de spam.
