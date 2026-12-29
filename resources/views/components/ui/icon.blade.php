@props(['name', 'size' => 20])

<svg {{ $attributes->class('shrink-0') }} width="{{ $size }}" height="{{ $size }}" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><use href="{{ asset('images/icons.svg') }}#{{ $name }}"/></svg>
