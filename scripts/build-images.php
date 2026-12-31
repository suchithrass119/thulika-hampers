<?php

/*
 * Creates responsive AVIF, WebP and JPEG versions of the storefront photographs.
 * Run with: composer images. Only new or changed photographs are processed.
 */

const WIDTHS = [480, 768, 1200, 1920];
const MAX_PIXELS = 40_000_000;

$source = dirname(__DIR__).'/resources/images/storefront';
$target = dirname(__DIR__).'/public/images/storefront';

if (! is_dir($target) && ! mkdir($target, 0775, true)) {
    exit("Cannot create {$target}\n");
}

$manifestFile = "{$target}/manifest.json";
$previous = is_file($manifestFile) ? json_decode((string) file_get_contents($manifestFile), true) : [];
$manifest = [];

// Photographs for design concepts D, E and F share the same pipeline.
$concepts = dirname(__DIR__).'/resources/images/concepts';

foreach ([...glob("{$source}/*.jpg") ?: [], ...glob("{$concepts}/*.jpg") ?: []] as $file) {
    $name = basename($file, '.jpg');
    $version = substr((string) hash_file('sha256', $file), 0, 10);

    if (($previous[$name]['version'] ?? null) === $version && is_file("{$target}/{$name}-{$previous[$name]['widths'][0]}.avif")) {
        $manifest[$name] = $previous[$name];

        continue;
    }

    $info = getimagesize($file);

    if ($info === false || $info[2] !== IMAGETYPE_JPEG || $info[0] * $info[1] > MAX_PIXELS) {
        fwrite(STDERR, "Skipped {$name}: not a JPEG, or larger than 40 megapixels\n");

        exit(1);
    }

    [$width, $height] = $info;
    $image = imagecreatefromjpeg($file);
    $widths = array_values(array_filter(WIDTHS, fn (int $w): bool => $w < $width));
    $widths[] = min($width, max(WIDTHS));

    foreach ($widths as $w) {
        $resized = imagescale($image, $w, (int) round($height * $w / $width), IMG_BICUBIC);
        imageavif($resized, "{$target}/{$name}-{$w}.avif", 58, 6);
        imagewebp($resized, "{$target}/{$name}-{$w}.webp", 80);
        imageinterlace($resized, true);
        imagejpeg($resized, "{$target}/{$name}-{$w}.jpg", 80);
    }

    $manifest[$name] = ['width' => $width, 'height' => $height, 'widths' => $widths, 'version' => $version];
    echo "{$name}\n";
}

file_put_contents($manifestFile, json_encode($manifest, JSON_PRETTY_PRINT)."\n");
echo count($manifest)." photographs ready\n";
