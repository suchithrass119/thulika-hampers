@props(['src', 'alt', 'width' => 768, 'height' => 960, 'eager' => false, 'sizes' => '100vw'])

<span {{ $attributes->class('photo') }}>
    <img
        src="{{ $src }}"
        sizes="{{ $sizes }}"
        width="{{ $width }}"
        height="{{ $height }}"
        alt="{{ $alt }}"
        @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
    >
</span>
