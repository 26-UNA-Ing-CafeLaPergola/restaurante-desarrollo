
param(
    [Parameter(Mandatory = $true)]
    [string]$LocalPath,

    [Parameter(Mandatory = $true)]
    [string]$FtpUrl,

    [string]$RemoteDirectory = '',

    [string]$Username = '',

    [string]$Password = '',

    [string]$UseSsl = 'false'
)

$ErrorActionPreference = 'Stop'

[System.Net.ServicePointManager]::SecurityProtocol = [System.Net.SecurityProtocolType]::Tls12

# Aceptar certificado autofirmado de FileZilla Server (solo laboratorio local)
[System.Net.ServicePointManager]::ServerCertificateValidationCallback = { $true }

# Obtener credenciales desde Jenkins
if ([string]::IsNullOrWhiteSpace($Username)) {
    $Username = $env:FTP_USER
}

if ([string]::IsNullOrWhiteSpace($Password)) {
    $Password = $env:FTP_PASSWORD
}

$usarSsl = @('true', '1', 'yes', 'si', 'sí') -contains $UseSsl.Trim().ToLower()

# Validar credenciales
if ([string]::IsNullOrWhiteSpace($Username) -or [string]::IsNullOrWhiteSpace($Password)) {
    throw 'ERROR: No se recibieron las credenciales FTP desde Jenkins.'
}

Write-Host "Usuario FTP recibido correctamente."
Write-Host "Conectando al servidor FTP: $FtpUrl"

function New-FtpRequest {
    param(
        [string]$Url,
        [string]$Method
    )

    $request = [System.Net.FtpWebRequest]::Create($Url)

    $request.Method = $Method

    $request.Credentials = New-Object System.Net.NetworkCredential(
        $Username,
        $Password
    )

    $request.UseBinary = $true
    $request.UsePassive = $true
    $request.EnableSsl = $usarSsl
    $request.KeepAlive = $false
    $request.Timeout = 60000
    $request.ReadWriteTimeout = 60000

    return $request
}

function Join-FtpUrl {
    param(
        [string]$Base,
        [string]$Relative
    )

    $partes = $Relative -split '[\\/]' |
        Where-Object { $_ -ne '' } |
        ForEach-Object {
            [System.Uri]::EscapeDataString($_)
        }

    if ($partes.Count -eq 0) {
        return $Base.TrimEnd('/')
    }

    return $Base.TrimEnd('/') + '/' + ($partes -join '/')
}

function Ensure-FtpDirectory {
    param(
        [string]$Url
    )

    try {
        $request = New-FtpRequest `
            -Url ($Url.TrimEnd('/') + '/') `
            -Method ([System.Net.WebRequestMethods+Ftp]::MakeDirectory)

        $response = $request.GetResponse()
        $response.Close()

    } catch [System.Net.WebException] {

        $respuesta = $_.Exception.Response

        if ($respuesta -and [int]$respuesta.StatusCode -eq 550) {
            return
        }

        throw
    }
}

# Validar carpeta local
if (-not (Test-Path -LiteralPath $LocalPath)) {
    throw "No existe la carpeta local a publicar: $LocalPath"
}

$raizLocal = (Resolve-Path -LiteralPath $LocalPath).Path.TrimEnd('\', '/')

# Preparar dirección FTP
$baseUrl = $FtpUrl.TrimEnd('/')

if (-not [string]::IsNullOrWhiteSpace($RemoteDirectory)) {
    $baseUrl = Join-FtpUrl -Base $baseUrl -Relative $RemoteDirectory.Trim('/')
}

Write-Host "Directorio remoto: $baseUrl"

$directoriosCreados = @{}
$publicados = 0

# Obtener archivos
$archivos = Get-ChildItem -LiteralPath $raizLocal -Recurse -File

foreach ($archivo in $archivos) {

    # No publicar archivos .env
    if ($archivo.Name -match '^\.env($|\.)') {
        Write-Host "Omitido por seguridad: $($archivo.Name)"
        continue
    }

    $relativa = $archivo.FullName.Substring($raizLocal.Length).TrimStart('\', '/')

    $relativaDir = Split-Path -Path $relativa -Parent

    # Crear directorios remotos
    if (-not [string]::IsNullOrWhiteSpace($relativaDir)) {

        $acumulado = ''

        foreach ($parte in ($relativaDir -split '[\\/]')) {

            if ([string]::IsNullOrWhiteSpace($parte)) {
                continue
            }

            if ($acumulado -eq '') {
                $acumulado = $parte
            } else {
                $acumulado = $acumulado + '/' + $parte
            }

            $urlDirectorio = Join-FtpUrl `
                -Base $baseUrl `
                -Relative $acumulado

            if (-not $directoriosCreados.ContainsKey($urlDirectorio)) {

                Ensure-FtpDirectory -Url $urlDirectorio

                $directoriosCreados[$urlDirectorio] = $true
            }
        }
    }

    # Subir archivo
    $urlDestino = Join-FtpUrl `
        -Base $baseUrl `
        -Relative $relativa

    Write-Host "Subiendo: $relativa"

    $request = New-FtpRequest `
        -Url $urlDestino `
        -Method ([System.Net.WebRequestMethods+Ftp]::UploadFile)

    $request.ContentLength = $archivo.Length

    $streamRemoto = $request.GetRequestStream()

    $streamLocal = [System.IO.File]::OpenRead($archivo.FullName)

    try {
        $streamLocal.CopyTo($streamRemoto)
    }
    finally {
        $streamLocal.Dispose()
        $streamRemoto.Dispose()
    }

    $response = $request.GetResponse()
    $response.Close()

    $publicados++
}

Write-Host "======================================"
Write-Host "DESPLIEGUE FTP COMPLETADO"
Write-Host "Archivos publicados: $publicados"
Write-Host "======================================"
