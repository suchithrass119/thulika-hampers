<?php

/*
 * Builds the Login A+ left-panel photograph from the approved hero photograph.
 * Run once, then: composer images
 */

$width = 1440;
$height = 1920;
$canvas = imagecreatetruecolor($width, $height);

$hero = imagecreatefromjpeg(dirname(__DIR__).'/resources/images/storefront/hero.jpg');
$scale = $height / imagesy($hero);
$scaledWidth = (int) round(imagesx($hero) * $scale);
$scaled = imagescale($hero, $scaledWidth, $height, IMG_BICUBIC);
$cropX = max(0, $scaledWidth - $width - 20);
$portrait = imagecrop($scaled, ['x' => $cropX, 'y' => 0, 'width' => $width, 'height' => $height]);

$fill = imagecolorat($portrait, 24, 24);
imagefilledrectangle($canvas, 0, 0, $width, $height, $fill);

$shift = 280;
for ($y = 0; $y < $height; $y++) {
    $sourceY = $y - $shift;
    if ($sourceY < 0) {
        continue;
    }
    $fade = $sourceY < 260 ? $sourceY / 260 : 1;
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($portrait, $x, $sourceY);
        if ($fade >= 1) {
            imagesetpixel($canvas, $x, $y, $rgb);

            continue;
        }
        $sr = ($rgb >> 16) & 0xFF;
        $sg = ($rgb >> 8) & 0xFF;
        $sb = $rgb & 0xFF;
        $dr = ($fill >> 16) & 0xFF;
        $dg = ($fill >> 8) & 0xFF;
        $db = $fill & 0xFF;
        $nr = (int) ($dr + ($sr - $dr) * $fade);
        $ng = (int) ($dg + ($sg - $dg) * $fade);
        $nb = (int) ($db + ($sb - $db) * $fade);
        imagesetpixel($canvas, $x, $y, imagecolorallocate($canvas, $nr, $ng, $nb));
    }
}

imagefilter($canvas, IMG_FILTER_COLORIZE, 18, -10, 2, 8);
imagefilter($canvas, IMG_FILTER_CONTRAST, -4);

$target = dirname(__DIR__).'/resources/images/storefront/auth-royal.jpg';
imageinterlace($canvas, true);
imagejpeg($canvas, $target, 90);
echo "Wrote {$target}\n";
