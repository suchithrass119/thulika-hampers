@props(['name', 'alt', 'sizes' => '100vw', 'eager' => false])

@php($photo = \App\Support\StorefrontImage::find($name))

<span {{ $attributes->class('photo') }}>
    <picture class="contents">
        <source type="image/avif" srcset="{{ $photo->srcset('avif') }}" sizes="{{ $sizes }}">
        <source type="image/webp" srcset="{{ $photo->srcset('webp') }}" sizes="{{ $sizes }}">
        <img
            src="{{ $photo->url() }}"
            srcset="{{ $photo->srcset('jpg') }}"
            sizes="{{ $sizes }}"
            width="{{ $photo->width }}"
            height="{{ $photo->height }}"
            alt="{{ $alt }}"
            @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
        >
    </picture>
</span>
