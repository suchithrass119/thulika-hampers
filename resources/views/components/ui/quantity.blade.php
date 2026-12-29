@props(['label' => 'Quantity', 'value' => 1, 'min' => 1, 'max' => 10])

<div {{ $attributes->class('quantity needs-js') }} role="group" aria-label="{{ $label }}" x-data="quantity" data-value="{{ $value }}" data-min="{{ $min }}" data-max="{{ $max }}">
    <button class="icon-btn" type="button" aria-label="One less" x-on:click="decrease" x-bind:disabled="atMin" @disabled($value <= $min)><x-ui.icon name="minus" size="18"/></button>
    <output aria-live="polite" x-text="value">{{ $value }}</output>
    <button class="icon-btn" type="button" aria-label="One more" x-on:click="increase" x-bind:disabled="atMax" @disabled($value >= $max)><x-ui.icon name="plus" size="18"/></button>
</div>
