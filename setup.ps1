# Prepares Thulika Hampers on Windows.
# Never needs Administrator, never changes the registry, Defender, firewall or
# execution policy, never overwrites an existing .env, never resets a database.

param(
    [switch]$Check,
    [switch]$Migrate
)

$ErrorActionPreference = 'Stop'
Set-Location -Path $PSScriptRoot

function Write-Info([string]$Message) { Write-Host "`n==> $Message" }
function Write-Ok([string]$Message) { Write-Host "    ok: $Message" }
function Write-WarnLine([string]$Message) { Write-Host "    warning: $Message" }
function Fail([string]$Message) { throw $Message }

function Find-Executable([string[]]$Names, [string[]]$ExtraPaths) {
    foreach ($name in $Names) {
        $fromEnv = [Environment]::GetEnvironmentVariable($name)
        if ($fromEnv -and (Test-Path $fromEnv)) { return $fromEnv }
        $cmd = Get-Command $name -ErrorAction SilentlyContinue
        if ($cmd) { return $cmd.Source }
    }
    foreach ($path in $ExtraPaths) {
        if ($path -and (Test-Path $path)) { return $path }
    }
    return $null
}

function Get-EnvValue([string]$Key) {
    if (-not (Test-Path '.env')) { return '' }
    foreach ($line in Get-Content -Path '.env') {
        if ($line -match "^$Key=(.*)$") {
            return $Matches[1].Trim('"')
        }
    }
    return ''
}

$phpExtra = @()
if ($env:PHP_BIN) { $phpExtra += $env:PHP_BIN }
$phpExtra += @(
    'C:\xampp\php\php.exe',
    'C:\laragon\bin\php\php.exe'
)
Get-ChildItem 'C:\laragon\bin\php' -Directory -ErrorAction SilentlyContinue | ForEach-Object {
    $phpExtra += (Join-Path $_.FullName 'php.exe')
}

$Php = Find-Executable @('PHP_BIN', 'php') $phpExtra
if (-not $Php) { Fail 'PHP not found. Install PHP 8.2, or set PHP_BIN to php.exe. See docs/SETUP-WINDOWS.md' }

$phpVersion = & $Php -r 'echo PHP_VERSION;'
$phpId = [int](& $Php -r 'echo PHP_VERSION_ID;')
if ($phpId -lt 80200) { Fail "PHP 8.2 or later is required, found $phpVersion" }
Write-Info 'Checking requirements'
Write-Ok "PHP $phpVersion (local development; production needs a supported PHP)"

$required = @('bcmath', 'curl', 'dom', 'fileinfo', 'gd', 'intl', 'mbstring', 'openssl', 'pdo_mysql', 'tokenizer', 'xml', 'zip')
$missing = @()
foreach ($extension in $required) {
    & $Php -r "exit(extension_loaded('$extension') ? 0 : 1);"
    if ($LASTEXITCODE -ne 0) { $missing += $extension }
}
if ($missing.Count -gt 0) { Fail ("missing PHP extensions: " + ($missing -join ', ')) }
Write-Ok 'PHP extensions'

$composerExtra = @()
if ($env:COMPOSER_BIN) { $composerExtra += $env:COMPOSER_BIN }
$composerExtra += @('C:\ProgramData\ComposerSetup\bin\composer.bat', 'C:\ProgramData\ComposerSetup\bin\composer.phar')
$Composer = Find-Executable @('COMPOSER_BIN', 'composer', 'composer.bat') $composerExtra
if (-not $Composer) { Fail 'Composer not found. Install Composer 2 and ensure it is on PATH, or set COMPOSER_BIN.' }

function Invoke-Composer {
    param([Parameter(ValueFromRemainingArguments = $true)][string[]]$ComposerArgs)
    if ($Composer -like '*.phar') {
        & $Php $Composer @ComposerArgs
    } else {
        & $Composer @ComposerArgs
    }
    if ($LASTEXITCODE -ne 0) { Fail "Composer failed: $($ComposerArgs -join ' ')" }
}

$composerVersion = Invoke-Composer --version --no-ansi
Write-Ok (($composerVersion | Select-Object -First 1).ToString())

$Node = Find-Executable @('NODE_BIN', 'node') @('C:\Program Files\nodejs\node.exe')
$Npm = Find-Executable @('NPM_BIN', 'npm.cmd', 'npm') @('C:\Program Files\nodejs\npm.cmd')
if (-not $Node) { Fail 'Node.js not found. Install Node.js 22.12 or later.' }
if (-not $Npm) { Fail 'npm not found.' }
$nodeVersion = & $Node -v
$nodeOk = & $Node -e "const [a,b]=process.versions.node.split('.').map(Number); process.exit(a>22||(a===22&&b>=12)?0:1)"
if ($LASTEXITCODE -ne 0) { Fail "Node.js 22.12 or later is required, found $nodeVersion" }
Write-Ok "Node.js $nodeVersion"

$mysqlExtra = @()
if ($env:MYSQL_BIN) { $mysqlExtra += $env:MYSQL_BIN }
$mysqlExtra += @('C:\xampp\mysql\bin\mysql.exe', 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe')
Get-ChildItem 'C:\laragon\bin\mysql' -Directory -ErrorAction SilentlyContinue | ForEach-Object {
    $mysqlExtra += (Join-Path $_.FullName 'bin\mysql.exe')
}
$Mysql = Find-Executable @('MYSQL_BIN', 'mysql') $mysqlExtra
if ($Mysql) {
    $mysqlVersion = & $Mysql --version
    Write-Ok $mysqlVersion
    if ("$mysqlVersion" -match 'MariaDB') {
        Write-WarnLine 'MariaDB was detected. This project targets MySQL 8.x; do not switch without checking compatibility.'
    }
} else {
    Write-WarnLine 'MySQL client not found. The site can start without a database until M005, but tests need MySQL 8.'
}

if ($Check) {
    Write-Info 'All requirements are met. Nothing was changed.'
    exit 0
}

Write-Info 'Installing PHP dependencies from composer.lock'
Invoke-Composer install --no-interaction --prefer-dist
if (-not (Test-Path 'vendor\autoload.php')) { Fail 'Composer finished but vendor/autoload.php is missing' }

Write-Info 'Installing JavaScript dependencies from package-lock.json'
& $Npm ci --no-fund
if ($LASTEXITCODE -ne 0) { Fail 'npm ci failed' }

Write-Info 'Preparing configuration'
if (Test-Path '.env') {
    Write-Ok '.env exists and was left unchanged'
    if (-not (Get-EnvValue 'APP_KEY')) { Write-WarnLine "APP_KEY is empty; run: `"$Php`" artisan key:generate" }
} else {
    Copy-Item '.env.example' '.env'
    & $Php artisan key:generate --ansi
    if ($LASTEXITCODE -ne 0) { Fail 'could not generate APP_KEY' }
    Write-Ok '.env created from the template'
}

if (Test-Path '.env.testing') {
    Write-Ok '.env.testing exists and was left unchanged'
} else {
    Copy-Item '.env.testing.example' '.env.testing'
    Write-Ok '.env.testing created from the template; put the test password in that file'
}

if (-not (Get-EnvValue 'DB_PASSWORD') -and [Environment]::UserInteractive) {
    $secure = Read-Host '    Database password for the restricted MySQL user (leave empty to skip)' -AsSecureString
    $bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
    try {
        $plain = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($bstr)
    } finally {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr)
    }
    if ($plain) {
        $updated = foreach ($line in Get-Content '.env') {
            if ($line -eq 'DB_PASSWORD=' -or $line -eq 'DB_PASSWORD=""') { "DB_PASSWORD=$plain" } else { $line }
        }
        $utf8 = New-Object System.Text.UTF8Encoding $false
        [System.IO.File]::WriteAllLines((Join-Path (Get-Location) '.env'), [string[]]$updated, $utf8)
        Write-Ok 'DB_PASSWORD written to .env'
        $plain = $null
    }
}

$dbReady = $false
& $Php artisan db:show --no-interaction 1>$null 2>$null
if ($LASTEXITCODE -eq 0) {
    $dbReady = $true
    Write-Ok 'database connection succeeded'
} else {
    Write-WarnLine 'database is not reachable with the current .env user. Create a restricted MySQL 8 user; never use root. See docs/SETUP-WINDOWS.md'
}

if ($Migrate) {
    if (-not $dbReady) { Fail 'cannot migrate: the database is not reachable' }
    Write-Info 'Running migrations'
    & $Php artisan migrate --force --no-interaction
    if ($LASTEXITCODE -ne 0) { Fail 'migrate failed' }
    Write-Info 'Seeding base data'
    & $Php artisan db:seed --force --no-interaction
    if ($LASTEXITCODE -ne 0) { Fail 'seed failed' }
} elseif ($dbReady) {
    Write-Info 'Database is reachable. Run .\setup.ps1 -Migrate to apply pending migrations.'
} else {
    Write-Info 'Database not touched.'
}

Write-Info 'Preparing photographs'
& $Php -d memory_limit=1G scripts/build-images.php
if ($LASTEXITCODE -ne 0) { Fail 'image preparation failed' }

Write-Info 'Building frontend assets'
if (Test-Path 'public\hot') {
    Remove-Item 'public\hot' -Force
    Write-WarnLine 'removed a leftover Vite hot file so Apache will use the compiled assets'
}
& $Npm run build
if ($LASTEXITCODE -ne 0) { Fail 'npm run build failed' }
if (-not (Test-Path 'public\build\manifest.json')) { Fail 'Vite manifest was not generated' }

Write-Info 'Preparing storage'
@(
    'storage\app\public',
    'storage\framework\cache',
    'storage\framework\sessions',
    'storage\framework\views',
    'storage\logs',
    'bootstrap\cache'
) | ForEach-Object { New-Item -ItemType Directory -Force -Path $_ | Out-Null }

if (-not (Test-Path 'public\storage')) {
    & $Php artisan storage:link --no-interaction 1>$null 2>$null
    if ($LASTEXITCODE -eq 0) {
        Write-Ok 'public/storage link created'
    } else {
        Write-WarnLine 'could not create public/storage. Private files stay in storage/app and are not published. Enable Developer Mode if you need the link.'
    }
} else {
    Write-Ok 'public/storage already exists'
}

& $Php artisan config:clear --no-interaction | Out-Null
& $Php artisan about --only=environment --no-interaction 1>$null
if ($LASTEXITCODE -ne 0) { Fail 'Laravel could not read the application configuration' }

Write-Info 'Setup finished'
Write-Host '    Local URL after Apache is configured: http://thulika.localhost'
Write-Host "    Optional troubleshooting server: `"$Php`" artisan serve"
Write-Host '    Remaining steps:'
Write-Host '      1. Put the database password in .env if it is still empty.'
Write-Host '      2. Install the Apache site in docs/LOCAL-APACHE-SETUP.md.'
Write-Host '      3. After frontend edits, run: npm run build'
