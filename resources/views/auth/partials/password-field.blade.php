@php
    $autocomplete = $autocomplete ?? 'current-password';
    $required = $required ?? true;
@endphp
<div class="auth-field">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="auth-password">
        <input id="{{ $id }}" name="{{ $id }}" type="password" autocomplete="{{ $autocomplete }}" @required($required)>
        <button class="auth-toggle" type="button" data-password-toggle aria-controls="{{ $id }}" aria-pressed="false" aria-label="Show password">
            <x-ui.icon name="eye" size="18"/>
        </button>
    </div>
</div>
