@props(['value'])
@php
    $label = str_replace('_', ' ', $value);
    $label = $label === 'sold out' ? 'Sold out' : ucfirst($label);
@endphp
<span class="admin-badge admin-badge--{{ $value }}">{{ $label }}</span>
