#!/usr/bin/env php
<?php

/**
 * Refuses a static demonstration package that is unsafe or too large for InfinityFree.
 *
 *   php scripts/scan-static-demo.php [directory]
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$package = $argv[1] ?? $root.'/deploy/infinityfree';

if (! is_dir($package)) {
    fwrite(STDERR, "error: package directory not found\n");
    exit(1);
}

$forbiddenNames = ['.env', '.env.testing', '.git', 'artisan', 'composer.json', 'composer.lock'];
$allowedExtensions = ['html', 'htm', 'css', 'js', 'txt', 'svg', 'json', 'jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'woff', 'woff2', 'ttf', 'ico'];
$needles = ['thulika.localhost', '127.0.0.1', 'localhost', '/dev/design-system', 'APP_KEY', 'DB_PASSWORD', 'BEGIN PRIVATE', 'ftpupload.net'];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($package, FilesystemIterator::SKIP_DOTS)
);

$count = 0;

foreach ($iterator as $file) {
    $path = $file->getPathname();
    $name = $file->getFilename();
    $relative = substr($path, strlen($package) + 1);
    $count++;

    if (in_array($name, $forbiddenNames, true) || str_contains($relative, '.git')) {
        fwrite(STDERR, "error: refusing forbidden file: {$relative}\n");
        exit(1);
    }

    if (preg_match('/\.(php|phtml|phar|sql|log|zip|env)$/i', $name) === 1) {
        fwrite(STDERR, "error: refusing executable, archive or private file: {$relative}\n");
        exit(1);
    }

    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if ($name !== '.htaccess' && ! in_array($extension, $allowedExtensions, true)) {
        fwrite(STDERR, "error: refusing unexpected file type: {$relative}\n");
        exit(1);
    }

    $size = $file->getSize();
    $limit = 10 * 1024 * 1024;
    if (preg_match('/\.(html|htm|js)$/i', $name) === 1) {
        $limit = 1024 * 1024;
    } elseif ($name === '.htaccess') {
        $limit = 1024;
    }

    if ($size > $limit) {
        fwrite(STDERR, "error: {$relative} is {$size} bytes and exceeds the {$limit} byte limit\n");
        exit(1);
    }

    if (! preg_match('/\.(html|css|js|txt|svg|json)$/i', $name) && $name !== '.htaccess') {
        continue;
    }

    $contents = (string) file_get_contents($path);
    foreach ($needles as $needle) {
        if (str_contains($contents, $needle)) {
            fwrite(STDERR, "error: {$relative} contains {$needle}\n");
            exit(1);
        }
    }
}

if (! is_file($package.'/index.html') || ! is_file($package.'/.htaccess')) {
    fwrite(STDERR, "error: package is missing index.html or .htaccess\n");
    exit(1);
}

fwrite(STDOUT, "Package scan passed ({$count} files).\n");
