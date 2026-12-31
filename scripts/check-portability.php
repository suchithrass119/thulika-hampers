<?php

/**
 * Fails when tracked application files use machine-specific paths or ports.
 * Documentation may mention this computer; application source may not.
 */
$root = dirname(__DIR__);
$scan = [
    $root.'/app',
    $root.'/bootstrap',
    $root.'/config',
    $root.'/database',
    $root.'/resources',
    $root.'/routes',
    $root.'/scripts',
    $root.'/setup.sh',
    $root.'/setup.ps1',
    $root.'/setup.bat',
    $root.'/.env.example',
    $root.'/.env.testing.example',
];

$forbidden = [
    '/var/www/html/thulika' => 'hardcoded project directory',
    'C:\\xampp\\htdocs\\thulika' => 'hardcoded Windows project directory',
    'C:/xampp/htdocs/thulika' => 'hardcoded Windows project directory',
    '127.0.0.1:8000' => 'hardcoded Artisan port in source that must stay portable',
    'localhost:5173' => 'hardcoded Vite port',
];

// scripts/check-portability.php itself names the forbidden strings.
$allow = [
    realpath(__FILE__),
];

$failed = [];

$files = [];
foreach ($scan as $path) {
    if (is_file($path)) {
        $files[] = $path;

        continue;
    }
    if (! is_dir($path)) {
        continue;
    }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $files[] = $file->getPathname();
        }
    }
}

foreach ($files as $file) {
    $real = realpath($file);
    if ($real !== false && in_array($real, $allow, true)) {
        continue;
    }
    $contents = (string) file_get_contents($file);
    foreach ($forbidden as $needle => $reason) {
        if (str_contains($contents, $needle)) {
            $failed[] = $file.': '.$reason.' ('.$needle.')';
        }
    }
}

if ($failed !== []) {
    fwrite(STDERR, "Portability check failed:\n- ".implode("\n- ", $failed)."\n");
    exit(1);
}

fwrite(STDOUT, "Portability check passed.\n");
