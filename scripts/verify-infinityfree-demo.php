#!/usr/bin/env php
<?php

/**
 * Checks the public static demonstration after an approved upload.
 *
 *   php scripts/verify-infinityfree-demo.php
 */

declare(strict_types=1);

$base = rtrim(getenv('INFINITYFREE_SITE_URL') ?: 'https://thulikahampers.gt.tc', '/');
$failures = [];

$pages = [
    '/' => 'Six designs for Thulika Hampers',
    '/preview/timeless/' => 'Timeless Luxury',
    '/preview/romantic/' => 'Romantic Boutique',
    '/preview/artisan/' => 'Contemporary Artisan',
    '/preview/royal/' => 'Royal Botanical Luxury',
    '/preview/minimal/' => 'Modern Minimalist Luxury',
    '/preview/enchanted/' => 'Enchanted Floral Boutique',
];

foreach ($pages as $path => $needle) {
    $response = fetchUrl($base.$path);
    if ($response['status'] !== 200) {
        $failures[] = $path.' returned HTTP '.$response['status'];

        continue;
    }
    if (! str_contains($response['body'], $needle)) {
        $failures[] = $path.' did not contain '.$needle;
    }
    if (! str_contains($response['body'], 'Demonstration only. Sample products and prices.')) {
        $failures[] = $path.' is missing the demonstration notice';
    }
    foreach (['thulika.localhost', '127.0.0.1', '/dev/design-system'] as $forbidden) {
        if (str_contains($response['body'], $forbidden)) {
            $failures[] = $path.' still contains '.$forbidden;
        }
    }
}

$localRoot = dirname(__DIR__).'/deploy/infinityfree';
$assets = [
    '/demo/notice.css',
    '/brand/brush-favicon.svg',
    '/images/compare/timeless-hero.jpg',
];

foreach (['css', 'js', 'woff2'] as $extension) {
    $found = firstFile($localRoot.'/build/assets', $extension);
    if ($found !== null) {
        $assets[] = '/build/assets/'.$found;
    }
}

foreach ($assets as $path) {
    $response = fetchUrl($base.$path);
    if ($response['status'] !== 200 || $response['body'] === '') {
        $failures[] = $path.' did not load';
    }
}

foreach (['/.env', '/.env.testing', '/.git/config', '/artisan', '/index.php', '/composer.json'] as $path) {
    $response = fetchUrl($base.$path);
    if ($response['status'] === 200 && looksSensitive($response['body'])) {
        $failures[] = $path.' exposed sensitive content';
    }
}

$http = fetchUrl('http://thulikahampers.gt.tc/', false);
if (! in_array($http['status'], [301, 302, 200], true)) {
    $failures[] = 'HTTP homepage returned '.$http['status'];
}

if ($failures !== []) {
    fwrite(STDERR, "Public verification failed:\n- ".implode("\n- ", $failures)."\n");
    exit(1);
}

fwrite(STDOUT, "Public demonstration checks passed for {$base}\n");

/**
 * @return array{status: int, body: string}
 */
function fetchUrl(string $url, bool $verify = true): array
{
    $curl = curl_init($url);
    if ($curl === false) {
        return ['status' => 0, 'body' => ''];
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'Mozilla/5.0 ThulikaDemoCheck',
        CURLOPT_SSL_VERIFYPEER => $verify,
        CURLOPT_SSL_VERIFYHOST => $verify ? 2 : 0,
    ]);

    $body = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);

    return ['status' => $status, 'body' => is_string($body) ? $body : ''];
}

function looksSensitive(string $body): bool
{
    foreach (['APP_KEY=', 'DB_PASSWORD=', 'BEGIN PRIVATE'] as $needle) {
        if (str_contains($body, $needle)) {
            return true;
        }
    }

    return str_contains($body, '<?php');
}

function firstFile(string $directory, string $extension): ?string
{
    if (! is_dir($directory)) {
        return null;
    }

    foreach (scandir($directory) ?: [] as $name) {
        if (str_ends_with(strtolower($name), '.'.$extension)) {
            return $name;
        }
    }

    return null;
}
