#!/usr/bin/env php
<?php

/**
 * Builds a static demonstration package for InfinityFree.
 *
 * The Laravel application is used only to render the current design previews.
 * The exported folder contains HTML, CSS, JavaScript, fonts and images.
 * It never copies .env, source code, Git metadata or database credentials.
 *
 *   php scripts/export-static-demo.php
 */

declare(strict_types=1);

use App\Modules\DesignSystem\Concept;
use App\Modules\DesignSystem\Direction;
use App\Modules\DesignSystem\Logo;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

$root = dirname(__DIR__);

require $root.'/vendor/autoload.php';

$app = require $root.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$bootstrapOrigin = rtrim((string) env('APP_URL', 'http://thulika.localhost'), '/');
$bootstrapHost = parse_url($bootstrapOrigin, PHP_URL_HOST) ?: 'thulika.localhost';
$app->instance('request', Request::create($bootstrapOrigin.'/', 'GET', [], [], [], [
    'HTTP_HOST' => $bootstrapHost,
]));
$kernel->bootstrap();

if (! $app->environment('local', 'testing')) {
    fwrite(STDERR, "error: export the demonstration only from a local or testing environment\n");
    exit(1);
}

$origin = rtrim((string) config('app.url'), '/');
$host = parse_url($origin, PHP_URL_HOST);

if (! is_string($host) || $host === '') {
    fwrite(STDERR, "error: APP_URL must contain a host name\n");
    exit(1);
}

$out = $root.'/deploy/infinityfree';
$zipPath = $root.'/deploy/thulikahampers-infinityfree.zip';

removeTree($out);
mkdir($out, 0755, true);

copyPublicAssets($root.'/public', $out);
writeStaticSupportFiles($out);

$pages = [
    '/' => '/dev/design-system/compare',
];

foreach (Concept::cases() as $concept) {
    $pages['/preview/'.$concept->value.'/'] = '/dev/design-system/preview/'.$concept->value;
    $pages['/preview/'.$concept->value.'/clean/'] = '/dev/design-system/preview/'.$concept->value.'?view=clean';
}

foreach (Direction::cases() as $direction) {
    $pages['/showcase/'.$direction->value.'/'] = '/dev/design-system?direction='.$direction->value;

    foreach (Logo::cases() as $logo) {
        $pages['/showcase/'.$direction->value.'/'.$logo->value.'/'] = '/dev/design-system?direction='.$direction->value.'&logo='.$logo->value;
    }
}

foreach ($pages as $publicPath => $localPath) {
    $html = renderLocalPage($kernel, $origin, $host, $localPath);
    $html = rewriteDemoHtml($html, $origin);
    writeHtml($out, $publicPath, $html);
}

assertSafePackage($out);
writeZip($out, $zipPath);

echo "Static demonstration package: deploy/infinityfree\n";
echo "Upload-ready ZIP: deploy/thulikahampers-infinityfree.zip\n";
echo "Nothing was published.\n";

function renderLocalPage(Kernel $kernel, string $origin, string $host, string $path): string
{
    $request = Request::create($origin.$path, 'GET', [], [], [], [
        'HTTP_HOST' => $host,
        'HTTPS' => 'off',
    ]);

    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $kernel->terminate($request, $response);

    if ($status !== 200) {
        throw new RuntimeException("Local preview {$path} returned HTTP {$status}");
    }

    return (string) $response->getContent();
}

function rewriteDemoHtml(string $html, string $origin): string
{
    $httpsOrigin = preg_replace('#^http://#', 'https://', $origin) ?: $origin;
    $escapedOrigin = str_replace('/', '\\/', $origin);
    $escapedHttpsOrigin = str_replace('/', '\\/', $httpsOrigin);
    $html = str_replace([$origin, $httpsOrigin, $escapedOrigin, $escapedHttpsOrigin], '', $html);

    $html = preg_replace('#/dev/design-system/preview/([a-z]+)\?view=clean#', '/preview/$1/clean/', $html) ?? $html;
    $html = preg_replace('#/dev/design-system/preview/([a-z]+)/?#', '/preview/$1/', $html) ?? $html;
    $html = str_replace('/dev/design-system/compare', '/', $html);
    $html = preg_replace('#/dev/design-system\?direction=([a-z]+)&(?:amp;)?logo=([a-z]+)#', '/showcase/$1/$2/', $html) ?? $html;
    $html = preg_replace('#/dev/design-system\?direction=([a-z]+)#', '/showcase/$1/', $html) ?? $html;

    if (! str_contains($html, '/demo/notice.css')) {
        $html = preg_replace('#</head>#', '    <link rel="stylesheet" href="/demo/notice.css">'."\n</head>", $html, 1) ?? $html;
    }

    $notice = '<p class="demo-notice" role="status">Demonstration only. Sample products and prices. No registration, checkout, payment or order submission.</p>';

    if (! str_contains($html, 'demo-notice')) {
        $html = preg_replace('#<body([^>]*)>#', '<body$1>'."\n".$notice, $html, 1) ?? $html;
    }

    return $html;
}

function writeHtml(string $out, string $publicPath, string $html): void
{
    $relative = trim($publicPath, '/');
    $dir = $relative === '' ? $out : $out.'/'.$relative;

    if ($relative !== '' && ! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
        throw new RuntimeException("Could not create {$relative}");
    }

    file_put_contents($dir.'/index.html', $html);
}

function copyPublicAssets(string $public, string $out): void
{
    foreach (['build', 'brand', 'images'] as $folder) {
        $source = $public.'/'.$folder;
        if (! is_dir($source)) {
            throw new RuntimeException("Missing public/{$folder}. Run the frontend build and image preparation first.");
        }
        copyTree($source, $out.'/'.$folder);
    }
}

function copyTree(string $source, string $destination): void
{
    mkdir($destination, 0755, true);
    $items = scandir($source) ?: [];

    foreach ($items as $item) {
        if ($item === '.' || $item === '..' || $item === 'hot') {
            continue;
        }

        $from = $source.'/'.$item;
        $to = $destination.'/'.$item;

        if (is_link($from)) {
            continue;
        }

        if (is_dir($from)) {
            copyTree($from, $to);

            continue;
        }

        $extension = strtolower(pathinfo($from, PATHINFO_EXTENSION));
        if (in_array($extension, ['php', 'phtml', 'phar', 'env'], true)) {
            continue;
        }

        copy($from, $to);
    }
}

function writeStaticSupportFiles(string $out): void
{
    mkdir($out.'/demo', 0755, true);

    file_put_contents($out.'/demo/notice.css', <<<'CSS'
.demo-notice {
    margin: 0;
    padding: 0.75rem 1rem;
    background: #242824;
    color: #f8f3e9;
    font: 600 0.95rem/1.4 system-ui, sans-serif;
    text-align: center;
}
CSS);

    file_put_contents($out.'/robots.txt', "User-agent: *\nDisallow: /\n");

    $htaccess = <<<'HTACCESS'
Options -Indexes
DirectoryIndex index.html
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteCond %{HTTP:X-Forwarded-Proto} !https
RewriteCond %{HTTPS} off
RewriteCond %{HTTP:CF-Visitor} !{"scheme":"https"}
RewriteRule (.*) https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
<IfModule mod_authz_core.c>
<FilesMatch "^\.">
Require all denied
</FilesMatch>
<FilesMatch "\.(php|phtml|phar|env|sql|log|zip)$">
Require all denied
</FilesMatch>
</IfModule>
<IfModule mod_headers.c>
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set Referrer-Policy strict-origin-when-cross-origin
Header always set X-Robots-Tag "noindex, nofollow"
Header always set Content-Security-Policy "default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; media-src 'self'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'"
</IfModule>
HTACCESS;

    if (strlen($htaccess) > 1024) {
        throw new RuntimeException('The static .htaccess file must stay within 1024 bytes for InfinityFree.');
    }

    file_put_contents($out.'/.htaccess', $htaccess);
}

function assertSafePackage(string $out): void
{
    $forbiddenNames = ['.env', '.env.testing', '.git', 'artisan', 'composer.json', 'composer.lock'];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($out, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        $path = $file->getPathname();
        $name = $file->getFilename();
        $relative = substr($path, strlen($out) + 1);

        if (in_array($name, $forbiddenNames, true) || str_contains($relative, '.git')) {
            throw new RuntimeException("Refusing to export forbidden file: {$relative}");
        }

        if (preg_match('/\.(php|phtml|phar|sql|log)$/i', $name) === 1) {
            throw new RuntimeException("Refusing to export executable or private file: {$relative}");
        }

        assertInfinityFreeSize($name, $relative, $file->getSize());

        if (! preg_match('/\.(html|css|js|txt|svg|json)$/i', $name) && $name !== '.htaccess') {
            continue;
        }

        $contents = (string) file_get_contents($path);
        foreach (['thulika.localhost', '127.0.0.1', 'localhost', '/dev/design-system', 'APP_KEY', 'DB_PASSWORD', 'BEGIN PRIVATE'] as $needle) {
            if (str_contains($contents, $needle)) {
                throw new RuntimeException("Refusing to export {$relative}: found {$needle}");
            }
        }
    }
}

function assertInfinityFreeSize(string $name, string $relative, int $size): void
{
    $limit = 10 * 1024 * 1024;

    if (preg_match('/\.(html|htm|php|js)$/i', $name) === 1) {
        $limit = 1024 * 1024;
    } elseif ($name === '.htaccess') {
        $limit = 10 * 1024;
    }

    if ($size > $limit) {
        throw new RuntimeException("Refusing to export {$relative}: {$size} bytes exceeds the InfinityFree limit of {$limit} bytes");
    }
}

function writeZip(string $source, string $zipPath): void
{
    if (! class_exists(ZipArchive::class)) {
        throw new RuntimeException('The PHP zip extension is required to build the upload package.');
    }

    if (is_file($zipPath)) {
        unlink($zipPath);
    }

    $zip = new ZipArchive;
    if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
        throw new RuntimeException('Could not create the ZIP package.');
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $file) {
        $path = $file->getPathname();
        $relative = substr($path, strlen($source) + 1);

        if ($file->isDir()) {
            $zip->addEmptyDir($relative);

            continue;
        }

        $zip->addFile($path, $relative);
    }

    $zip->close();
}

function removeTree(string $path): void
{
    if (! is_dir($path)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($iterator as $file) {
        $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }

    rmdir($path);
}
