# Prints a ready-to-install Apache virtual host for XAMPP or Laragon.
# Changes nothing. Does not need Administrator.

param(
    [ValidateSet('xampp', 'laragon')]
    [string]$Stack = 'xampp',
    [string]$ProjectRoot = ''
)

$ErrorActionPreference = 'Stop'
$repo = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
if (-not $ProjectRoot) { $ProjectRoot = $repo }
$ProjectRoot = (Resolve-Path $ProjectRoot).Path

if (-not (Test-Path (Join-Path $ProjectRoot 'artisan')) -or
    -not (Test-Path (Join-Path $ProjectRoot 'public\index.php'))) {
    throw "Not a Thulika project: $ProjectRoot"
}

$templateName = if ($Stack -eq 'laragon') {
    'thulika.localhost.laragon.conf'
} else {
    'thulika.localhost.xampp.conf'
}
$template = Join-Path $repo "scripts\apache\$templateName"
$apachePath = ($ProjectRoot -replace '\\', '/')
(Get-Content -Raw -Path $template) -replace 'PROJECT_ROOT', $apachePath
