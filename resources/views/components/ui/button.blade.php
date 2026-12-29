@props(['variant' => 'primary', 'href' => null, 'loading' => false, 'icon' => null])

@php($classes = $attributes->class(['btn', "btn--{$variant}"]))

@if ($href)
    <a {{ $classes }} href="{{ $href }}">{{ $slot }}@if ($icon)<x-ui.icon :name="$icon"/>@endif</a>
@else
    <button {{ $classes->merge(['type' => 'button']) }} @if ($loading) aria-busy="true" aria-disabled="true" @endif>
        @if ($loading)
            <span class="spinner" aria-hidden="true"></span>
        @endif
        {{ $slot }}
        @if ($icon)
            <x-ui.icon :name="$icon"/>
        @endif
    </button>
@endif
