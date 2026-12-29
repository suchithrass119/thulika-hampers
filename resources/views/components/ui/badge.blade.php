@props(['tone' => 'plain'])

<span {{ $attributes->class(['badge', "badge--{$tone}" => $tone !== 'plain']) }}>{{ $slot }}</span>
