<?php

/*
 * Builds the Login A+ left-panel photograph from the owner-supplied login
 * reference. Branding is inpainted so the live page can render the official
 * logo and tagline as HTML. Flowers, the leaf and the hamper stay in the crop.
 * Run once, then: composer images
 */

$reference = '/tmp/thulika-m0042c/login-reference.jpg';
if (! is_file($reference)) {
    $reference = dirname(__DIR__).'/docs/m004-2c-login/login-reference.jpg';
}

$source = imagecreatefromjpeg($reference);
if ($source === false) {
    fwrite(STDERR, "Could not read {$reference}\n");
    exit(1);
}

$panel = imagecrop($source, ['x' => 0, 'y' => 0, 'width' => 556, 'height' => 640]);
if ($panel === false) {
    fwrite(STDERR, "Could not crop the left panel\n");
    exit(1);
}

$width = imagesx($panel);
$height = imagesy($panel);

$rgb = static function ($image, int $x, int $y): array {
    $color = imagecolorat($image, $x, $y);

    return [($color >> 16) & 0xFF, ($color >> 8) & 0xFF, $color & 0xFF];
};

$pack = static function (int $r, int $g, int $b): int {
    return (max(0, min(255, $r)) << 16) | (max(0, min(255, $g)) << 8) | max(0, min(255, $b));
};

$luma = static function (int $r, int $g, int $b): float {
    return (0.2126 * $r) + (0.7152 * $g) + (0.0722 * $b);
};

$window = ['x1' => 166, 'y1' => 26, 'x2' => 384, 'y2' => 212];
$mask = array_fill(0, $height, array_fill(0, $width, false));

for ($y = $window['y1']; $y <= $window['y2']; $y++) {
    for ($x = $window['x1']; $x <= $window['x2']; $x++) {
        [$r, $g, $b] = $rgb($panel, $x, $y);
        if ($luma($r, $g, $b) > 36 && $r > 60) {
            $mask[$y][$x] = true;
        }
    }
}

$dilated = $mask;
for ($y = $window['y1']; $y <= $window['y2']; $y++) {
    for ($x = $window['x1']; $x <= $window['x2']; $x++) {
        if (! $mask[$y][$x]) {
            continue;
        }
        for ($oy = -5; $oy <= 5; $oy++) {
            for ($ox = -5; $ox <= 5; $ox++) {
                $nx = $x + $ox;
                $ny = $y + $oy;
                if ($nx < $window['x1'] || $nx > $window['x2'] || $ny < $window['y1'] || $ny > $window['y2']) {
                    continue;
                }
                $dilated[$ny][$nx] = true;
            }
        }
    }
}
$mask = $dilated;

$known = [];
for ($y = 0; $y < $height; $y++) {
    $known[$y] = [];
    for ($x = 0; $x < $width; $x++) {
        $known[$y][$x] = ! $mask[$y][$x];
    }
}

for ($pass = 0; $pass < 80; $pass++) {
    $next = $known;
    $changed = false;
    for ($y = $window['y1']; $y <= $window['y2']; $y++) {
        for ($x = $window['x1']; $x <= $window['x2']; $x++) {
            if (! $mask[$y][$x] || $known[$y][$x]) {
                continue;
            }
            $sumR = 0;
            $sumG = 0;
            $sumB = 0;
            $count = 0;
            for ($oy = -1; $oy <= 1; $oy++) {
                for ($ox = -1; $ox <= 1; $ox++) {
                    if ($ox === 0 && $oy === 0) {
                        continue;
                    }
                    $nx = $x + $ox;
                    $ny = $y + $oy;
                    if ($nx < 0 || $ny < 0 || $nx >= $width || $ny >= $height || ! $known[$ny][$nx]) {
                        continue;
                    }
                    [$r, $g, $b] = $rgb($panel, $nx, $ny);
                    $sumR += $r;
                    $sumG += $g;
                    $sumB += $b;
                    $count++;
                }
            }
            if ($count === 0) {
                continue;
            }
            imagesetpixel($panel, $x, $y, $pack((int) round($sumR / $count), (int) round($sumG / $count), (int) round($sumB / $count)));
            $next[$y][$x] = true;
            $changed = true;
        }
    }
    $known = $next;
    if (! $changed) {
        break;
    }
}

$blurred = imagecrop($panel, ['x' => 0, 'y' => 0, 'width' => $width, 'height' => $height]);
if ($blurred === false) {
    fwrite(STDERR, "Could not copy the panel for blending\n");
    exit(1);
}
for ($y = $window['y1']; $y <= $window['y2']; $y++) {
    for ($x = $window['x1']; $x <= $window['x2']; $x++) {
        if (! $mask[$y][$x]) {
            continue;
        }
        $sumR = 0;
        $sumG = 0;
        $sumB = 0;
        $count = 0;
        for ($oy = -1; $oy <= 1; $oy++) {
            for ($ox = -1; $ox <= 1; $ox++) {
                $nx = min($width - 1, max(0, $x + $ox));
                $ny = min($height - 1, max(0, $y + $oy));
                [$r, $g, $b] = $rgb($panel, $nx, $ny);
                $sumR += $r;
                $sumG += $g;
                $sumB += $b;
                $count++;
            }
        }
        $noise = (($x * 17) + ($y * 31)) % 5 - 2;
        imagesetpixel(
            $blurred,
            $x,
            $y,
            $pack(
                (int) round($sumR / $count) + $noise,
                (int) round($sumG / $count) + $noise,
                (int) round($sumB / $count) + $noise,
            ),
        );
    }
}
$panel = $blurred;

$canvas = imagescale($panel, 1112, 1280, IMG_BICUBIC);
$target = dirname(__DIR__).'/resources/images/storefront/auth-royal.jpg';
imageinterlace($canvas, true);
imagejpeg($canvas, $target, 92);
echo "Wrote {$target}\n";
