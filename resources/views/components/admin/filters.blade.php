@props(['action', 'reset'])
<form {{ $attributes->class(['admin-card', 'admin-filters']) }} method="get" action="{{ $action }}">
    {{ $slot }}
    <div class="admin-actions">
        <x-admin.button type="submit">Apply filters</x-admin.button>
        <x-admin.button variant="ghost" :href="$reset">Reset filters</x-admin.button>
    </div>
</form>
