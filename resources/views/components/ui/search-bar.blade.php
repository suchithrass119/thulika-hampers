@props(['id', 'action' => '#', 'label' => 'Gifts'])

<form {{ $attributes->class('search') }} role="search" aria-label="{{ $label }}" action="{{ $action }}" method="get" x-data="searchBar">
    <label class="sr-only" for="{{ $id }}">Search gifts</label>
    <x-ui.icon name="search"/>
    <input class="control search__input" id="{{ $id }}" name="q" type="search" maxlength="80" autocomplete="off" placeholder="Search gifts or occasions" x-ref="input" x-model="query">
    <button class="icon-btn search__clear needs-js" type="button" aria-label="Clear search" x-cloak x-show="hasQuery" x-on:click="clear"><x-ui.icon name="x"/></button>
</form>
