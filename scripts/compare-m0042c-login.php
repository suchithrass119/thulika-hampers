<?php

/*
 * Places the owner login reference beside the captured 1440px login.
 */

$docs = dirname(__DIR__).'/docs/m004-2c-login';
$reference = imagecreatefromjpeg($docs.'/login-reference.jpg');
$login = imagecreatefrompng($docs.'/login-1440.png');

if ($reference === false || $login === false) {
    fwrite(STDERR, "Could not read the reference or the 1440px login screenshot\n");
    exit(1);
}

$height = 640;
$refWidth = (int) round(imagesx($reference) * $height / imagesy($reference));
$loginWidth = (int) round(imagesx($login) * $height / imagesy($login));
$gap = 24;
$canvas = imagecreatetruecolor($refWidth + $loginWidth + $gap + 32, $height + 32);
$ivory = imagecolorallocate($canvas, 251, 247, 239);
imagefilledrectangle($canvas, 0, 0, imagesx($canvas), imagesy($canvas), $ivory);

imagecopyresampled($canvas, $reference, 16, 16, 0, 0, $refWidth, $height, imagesx($reference), imagesy($reference));
imagecopyresampled($canvas, $login, 16 + $refWidth + $gap, 16, 0, 0, $loginWidth, $height, imagesx($login), imagesy($login));

imagepng($canvas, $docs.'/reference-comparison.png');
echo "Wrote {$docs}/reference-comparison.png\n";
