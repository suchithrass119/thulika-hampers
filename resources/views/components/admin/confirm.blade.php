@props(['id', 'title', 'action', 'method' => 'post', 'submit' => 'Confirm'])
<dialog class="admin-dialog" id="{{ $id }}">
    <h2>{{ $title }}</h2>
    {{ $slot }}
    <form method="post" action="{{ $action }}" data-admin-busy>
        @csrf
        @if ($method !== 'post')
            @method($method)
        @endif
        <div class="admin-actions">
            <x-admin.button type="submit">{{ $submit }}</x-admin.button>
            <x-admin.button variant="ghost" type="button" data-close>Cancel</x-admin.button>
        </div>
    </form>
</dialog>
