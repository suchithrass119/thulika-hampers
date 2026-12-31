@php($text = $bagText ?? null)
<button class="{{ $bagClass ?? 'icon-btn' }} needs-js" type="button" data-open="bag" aria-haspopup="dialog" x-data x-bind:aria-label="$store.bag.label" aria-label="Open bag">
    @if ($text)<span>{{ $text }}</span>@else<x-ui.icon name="shopping-bag"/>@endif
    <span class="icon-btn__count" aria-hidden="true" x-cloak x-show="$store.bag.hasLines" x-text="$store.bag.count"></span>
</button>
