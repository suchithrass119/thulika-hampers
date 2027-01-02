@props(['id', 'label'])
<div class="admin-filter">
    <label for="{{ $id }}">{{ $label }}</label>
    {{ $slot }}
</div>
