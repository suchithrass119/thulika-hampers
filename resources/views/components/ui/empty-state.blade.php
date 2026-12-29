@props(['title', 'text'])

<div {{ $attributes->class('notice') }}>
    <x-ui.icon class="text-action" name="gift" size="36"/>
    <p class="font-display text-heading">{{ $title }}</p>
    <p class="text-muted">{{ $text }}</p>
    {{ $slot }}
</div>
