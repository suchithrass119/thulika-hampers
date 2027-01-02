@props(['eyebrow' => null, 'title', 'text' => null, 'level' => 'h2'])

@php
    $tag = in_array($level, ['h2', 'h3'], true) ? $level : 'h2';
@endphp

<header {{ $attributes->class('home-heading') }}>
    @if ($eyebrow)
        <p class="home-heading__eyebrow">{{ $eyebrow }}</p>
    @endif
    <{{ $tag }} class="home-heading__title">{{ $title }}</{{ $tag }}>
    @if ($text)
        <p class="home-heading__text">{{ $text }}</p>
    @endif
</header>
