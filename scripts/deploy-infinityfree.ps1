# Builds, scans and uploads the static demonstration package to InfinityFree.
# The FTP password is typed locally with hidden input. It is never stored.
#
#   .\scripts\deploy-infinityfree.ps1
#   .\scripts\deploy-infinityfree.ps1 -UploadOnly
#   .\scripts\deploy-infinityfree.ps1 -Rollback

param(
    [switch]$UploadOnly,
    [switch]$Rollback
)

$ErrorActionPreference = 'Stop'
Set-Location -Path (Join-Path $PSScriptRoot '..')
$Root = Get-Location

function Fail([string]$Message) {
    Write-Error $Message
    exit 1
}

if (-not (Get-Command php -ErrorAction SilentlyContinue)) { Fail 'php is required' }
if (-not (Get-Command npm -ErrorAction SilentlyContinue)) { Fail 'npm is required' }

if ($Rollback) {
    $previous = Join-Path $Root 'deploy\rollback-previous'
    if (-not (Test-Path $previous)) { Fail 'no deploy\rollback-previous package is available' }
    $current = Join-Path $Root 'deploy\infinityfree'
    if (Test-Path $current) { Remove-Item -Recurse -Force $current }
    Copy-Item -Recurse $previous $current
    $UploadOnly = $true
}
elseif (-not $UploadOnly) {
    $current = Join-Path $Root 'deploy\infinityfree'
    $previous = Join-Path $Root 'deploy\rollback-previous'
    if (Test-Path $current) {
        if (Test-Path $previous) { Remove-Item -Recurse -Force $previous }
        Copy-Item -Recurse $current $previous
    }
    npm run build
    php scripts/export-static-demo.php
}

php scripts/scan-static-demo.php (Join-Path $Root 'deploy\infinityfree')

Write-Host 'Checking explicit FTPS before asking for the password.'
php scripts/deploy-infinityfree.php --probe-only
if ($LASTEXITCODE -ne 0) {
    Fail 'Explicit FTPS could not be confirmed. Plain FTP will not be used.'
}

$hostName = Read-Host 'FTP hostname [ftpupload.net]'
if ([string]::IsNullOrWhiteSpace($hostName)) { $hostName = 'ftpupload.net' }

$port = Read-Host 'FTP port [21]'
if ([string]::IsNullOrWhiteSpace($port)) { $port = '21' }

$remote = Read-Host 'Remote directory [htdocs]'
if ([string]::IsNullOrWhiteSpace($remote)) { $remote = 'htdocs' }

$username = Read-Host 'FTP username'
$secure = Read-Host 'FTP password' -AsSecureString
$bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
try {
    $password = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($bstr)
}
finally {
    [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr)
}

if ([string]::IsNullOrWhiteSpace($username) -or [string]::IsNullOrWhiteSpace($password)) {
    Fail 'FTP username and password are required'
}

$env:INFINITYFREE_FTP_HOST = $hostName
$env:INFINITYFREE_FTP_PORT = $port
$env:INFINITYFREE_FTP_REMOTE = $remote
$env:INFINITYFREE_FTP_USER = $username

$psi = New-Object System.Diagnostics.ProcessStartInfo
$psi.FileName = 'php'
$psi.Arguments = 'scripts/deploy-infinityfree.php --password-stdin'
$psi.RedirectStandardInput = $true
$psi.UseShellExecute = $false
$process = [System.Diagnostics.Process]::Start($psi)
$process.StandardInput.WriteLine($password)
$process.StandardInput.Close()
$process.WaitForExit()
$password = $null
Remove-Item Env:INFINITYFREE_FTP_USER -ErrorAction SilentlyContinue

if ($process.ExitCode -ne 0) {
    Fail 'FTPS upload failed'
}

Write-Host ''
Write-Host 'Upload finished. Checking the public demonstration address.'
php scripts/verify-infinityfree-demo.php
if ($LASTEXITCODE -ne 0) {
    Fail 'Public verification failed'
}
