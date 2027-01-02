@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])
@php
    $classes = ['admin-btn'];
    if ($variant === 'ghost') {
        $classes[] = 'admin-btn--ghost';
    }
@endphp
@if ($href)
    <a {{ $attributes->class($classes) }} href="{{ $href }}">{{ $slot }}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => $type]) }}>{{ $slot }}</button>
@endif
