# Script de preparacion de entorno local para CI/CD con Jenkins
$dirs = @('C:\ftp', 'C:\ftp\staging', 'C:\ftp\produccion')
foreach ($d in $dirs) {
    if (-not (Test-Path $d)) {
        New-Item -ItemType Directory -Path $d -Force | Out-Null
        Write-Host "Carpeta creada: $d"
    } else {
        Write-Host "Carpeta existente: $d"
    }
}

$envStaging = @'
APP_NAME=Restaurante_Staging
APP_ENV=staging
APP_KEY=base64:gzbheoYd5Naz6yPtog5HtlVzPBNO59gJAHsJ5tOOvjk=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8091

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurante_staging
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=30

ADMIN_CORREO=admin@restaurante.com
ADMIN_PASSWORD=Admin1234

CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
MAIL_MAILER=log
'@

$envProd = @'
APP_NAME=Restaurante_Produccion
APP_ENV=production
APP_KEY=base64:gzbheoYd5Naz6yPtog5HtlVzPBNO59gJAHsJ5tOOvjk=
APP_DEBUG=false
APP_URL=http://127.0.0.1:8092

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurante
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=30

ADMIN_CORREO=admin@restaurante.com
ADMIN_PASSWORD=Admin1234

CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
MAIL_MAILER=log
'@

[System.IO.File]::WriteAllText('C:\ftp\staging\.env', $envStaging, [System.Text.Encoding]::UTF8)
Write-Host "C:\ftp\staging\.env listo."

[System.IO.File]::WriteAllText('C:\ftp\produccion\.env', $envProd, [System.Text.Encoding]::UTF8)
Write-Host "C:\ftp\produccion\.env listo."

$mysqlExe = 'C:\xampp-windows-x64-8.2.12-0-VS16\xampp\mysql\bin\mysql.exe'
if (Test-Path $mysqlExe) {
    & $mysqlExe -u root -e "CREATE DATABASE IF NOT EXISTS restaurante; CREATE DATABASE IF NOT EXISTS restaurante_test; CREATE DATABASE IF NOT EXISTS restaurante_staging;"
    Write-Host "Bases de datos verificadas en MySQL."
} else {
    Write-Host "Cliente mysql no encontrado en ruta por defecto de XAMPP."
}

if (Test-Path 'C:\selenium\selenium-server-4.51.0.jar') {
    Write-Host "Selenium Server JAR presente en C:\selenium\selenium-server-4.51.0.jar."
}
