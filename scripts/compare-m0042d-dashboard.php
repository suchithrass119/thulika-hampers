<?php

/*
 * Places the approved Dashboard K reference beside the captured 1440px dashboard.
 */

$docs = dirname(__DIR__).'/docs/m004-2d-dashboard';
$reference = imagecreatefromjpeg($docs.'/dashboard-k-reference.jpg');
$dashboard = imagecreatefrompng($docs.'/dashboard-1440-viewport.png');

if ($reference === false || $dashboard === false) {
    fwrite(STDERR, "Could not read the reference or the 1440px dashboard screenshot\n");
    exit(1);
}

$height = 576;
$width = 1024;
$gap = 24;
$canvas = imagecreatetruecolor(($width * 2) + $gap + 32, $height + 32);
$ivory = imagecolorallocate($canvas, 251, 247, 239);
imagefilledrectangle($canvas, 0, 0, imagesx($canvas), imagesy($canvas), $ivory);

imagecopyresampled($canvas, $reference, 16, 16, 0, 0, $width, $height, imagesx($reference), imagesy($reference));
imagecopyresampled($canvas, $dashboard, 16 + $width + $gap, 16, 0, 0, $width, $height, imagesx($dashboard), imagesy($dashboard));

imagepng($canvas, $docs.'/reference-comparison.png');
echo "Wrote {$docs}/reference-comparison.png\n";
