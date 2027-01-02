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
            <button class="admin-btn" type="submit">{{ $submit }}</button>
            <button class="admin-btn admin-btn--ghost" type="button" data-close>Cancel</button>
        </div>
    </form>
</dialog>
