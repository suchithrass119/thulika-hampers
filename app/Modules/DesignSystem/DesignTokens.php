<?php

namespace App\Modules\DesignSystem;

use RuntimeException;

/** Reads colours from the theme stylesheets, so the showcase can never disagree with the CSS. */
final class DesignTokens
{
    /** @return array<string, string> token name => hex value */
    public static function colours(Direction $direction): array
    {
        $css = (string) file_get_contents(resource_path("css/themes/{$direction->value}.css"));

        preg_match_all('/--color-([a-z-]+):\s*(#[0-9a-f]{6});/i', $css, $matches);

        if ($matches[1] === []) {
            throw new RuntimeException("No colours found for {$direction->value}.");
        }

        return array_combine($matches[1], array_map(strtoupper(...), $matches[2]));
    }

    /** WCAG 2 contrast ratio between two hex colours. */
    public static function contrast(string $first, string $second): float
    {
        $a = self::luminance($first);
        $b = self::luminance($second);

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    }

    private static function luminance(string $hex): float
    {
        [$red, $green, $blue] = array_map(function (string $channel): float {
            $value = hexdec($channel) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }
}
