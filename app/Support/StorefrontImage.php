<?php

namespace App\Support;

use RuntimeException;

/**
 * A photograph prepared by scripts/build-images.php.
 */
final readonly class StorefrontImage
{
    /**
     * @param  list<int>  $widths
     */
    private function __construct(
        private string $name,
        public int $width,
        public int $height,
        private array $widths,
        private string $version,
    ) {}

    public static function find(string $name): self
    {
        /** @var array<string, array{width: int, height: int, widths: list<int>, version: string}>|null $manifest */
        static $manifest = null;

        $manifest ??= json_decode((string) @file_get_contents(public_path('images/storefront/manifest.json')), true);

        $entry = $manifest[$name] ?? throw new RuntimeException("Photograph [{$name}] is not prepared. Run: composer images");

        return new self($name, $entry['width'], $entry['height'], $entry['widths'], $entry['version']);
    }

    public function srcset(string $format): string
    {
        return implode(', ', array_map(fn (int $width): string => $this->file($width, $format)." {$width}w", $this->widths));
    }

    /** The smallest version at least this wide. */
    public function url(int $width = 768): string
    {
        $chosen = $this->width;

        foreach ($this->widths as $chosen) {
            if ($chosen >= $width) {
                break;
            }
        }

        return $this->file($chosen, 'jpg');
    }

    private function file(int $width, string $format): string
    {
        return asset("images/storefront/{$this->name}-{$width}.{$format}")."?v={$this->version}";
    }
}
