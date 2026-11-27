$ErrorActionPreference = "Stop"
Set-Location (Split-Path $PSScriptRoot -Parent)
if (Test-Path ".env") { throw "Ya existe .env. Se conserva; no se sobrescribe." }
function NuevaClave {
    $bytes = New-Object byte[] 24
    $rng = [System.Security.Cryptography.RandomNumberGenerator]::Create()
    try { $rng.GetBytes($bytes) } finally { $rng.Dispose() }
    return ([BitConverter]::ToString($bytes)).Replace("-", "").ToLower()
}
$contenido = "DB_PASSWORD=$(NuevaClave)
DB_ROOT_PASSWORD=$(NuevaClave)
DIRECCION=:80
HTTP_PORT=8086
HTTPS_PORT=8444
"
[System.IO.File]::WriteAllText((Join-Path (Get-Location) ".env"), $contenido, (New-Object System.Text.UTF8Encoding($false)))
Write-Host "Configuración creada. Ejecuta docker compose up -d --build."
