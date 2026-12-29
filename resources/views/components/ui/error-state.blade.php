@props(['title', 'text'])

<div {{ $attributes->class('notice') }} role="alert">
    <x-ui.icon class="text-danger" name="circle-alert" size="36"/>
    <p class="font-display text-heading">{{ $title }}</p>
    <p class="text-muted">{{ $text }}</p>
    {{ $slot }}
</div>
