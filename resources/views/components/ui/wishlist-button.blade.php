@props(['slug', 'name'])

<button {{ $attributes->class('icon-btn wish needs-js') }} type="button" aria-pressed="false" aria-label="Save {{ $name }} to wishlist" x-data="wishlistButton" data-slug="{{ $slug }}" data-name="{{ $name }}" x-bind:aria-pressed="pressed" x-on:click="toggle"><x-ui.icon name="heart"/></button>
