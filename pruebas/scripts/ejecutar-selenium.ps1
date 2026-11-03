param(
    [string]$BaseUrl = 'http://127.0.0.1:8091',
    [string]$SeleniumUrl = 'http://127.0.0.1:4444'
)

$ErrorActionPreference = 'Stop'
$raiz = Split-Path -Parent $PSScriptRoot
$reportes = Join-Path $raiz 'reports'
$capturas = Join-Path $reportes 'screenshots'

New-Item -ItemType Directory -Force -Path $reportes, $capturas | Out-Null

function Test-PuertoAbierto {
    param([string]$HostName, [int]$Puerto)

    $cliente = New-Object System.Net.Sockets.TcpClient
    try {
        $tarea = $cliente.ConnectAsync($HostName, $Puerto)
        return $tarea.Wait(1500) -and $cliente.Connected
    } catch {
        return $false
    } finally {
        $cliente.Dispose()
    }
}

$uri = [System.Uri]$SeleniumUrl
$hostSelenium = $uri.Host
$puertoSelenium = if ($uri.Port -gt 0) { $uri.Port } else { 4444 }

$procesoSelenium = $null
$iniciadoPorScript = $false

if (-not (Test-PuertoAbierto -HostName $hostSelenium -Puerto $puertoSelenium)) {
    $jar = $env:SELENIUM_JAR
    if ([string]::IsNullOrWhiteSpace($jar)) {
        $jar = 'C:\selenium\selenium-server-4.51.0.jar'
    }

    $java = (Get-Command java -ErrorAction SilentlyContinue).Source
    if ([string]::IsNullOrWhiteSpace($java)) {
        throw 'No se encontró Java en el PATH para iniciar Selenium Server.'
    }

    if (-not (Test-Path -LiteralPath $jar)) {
        throw "No se encontró el archivo de Selenium Server en '$jar'. Configure la variable SELENIUM_JAR."
    }

    Write-Host "Iniciando Selenium Server en el puerto $puertoSelenium..."
    $logSalida = Join-Path $reportes 'selenium-server.out.log'
    $logError = Join-Path $reportes 'selenium-server.err.log'

    $procesoSelenium = Start-Process -FilePath $java -ArgumentList @(
        '-jar', $jar, 'standalone', '--port', $puertoSelenium
    ) -RedirectStandardOutput $logSalida -RedirectStandardError $logError -PassThru -WindowStyle Hidden

    $iniciadoPorScript = $true

    $limite = (Get-Date).AddSeconds(90)
    while ((Get-Date) -lt $limite -and -not (Test-PuertoAbierto -HostName $hostSelenium -Puerto $puertoSelenium)) {
        Start-Sleep -Seconds 2
    }

    if (-not (Test-PuertoAbierto -HostName $hostSelenium -Puerto $puertoSelenium)) {
        throw "Selenium Server no respondió en $SeleniumUrl después de 90 segundos. Revise $logError."
    }
}

$env:BASE_URL = $BaseUrl
$env:SELENIUM_URL = $SeleniumUrl

$codigo = 0
try {
    Write-Host "Ejecutando pruebas Selenium contra $BaseUrl..."
    Push-Location $raiz
    & php vendor\bin\phpunit --configuration phpunit.xml
    $codigo = $LASTEXITCODE
} finally {
    Pop-Location

    if ($iniciadoPorScript -and $procesoSelenium -and -not $procesoSelenium.HasExited) {
        Write-Host 'Deteniendo Selenium Server iniciado por este script...'
        Stop-Process -Id $procesoSelenium.Id -Force -ErrorAction SilentlyContinue
    }
}

exit $codigo
