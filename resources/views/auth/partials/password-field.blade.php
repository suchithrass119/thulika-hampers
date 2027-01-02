@php
    $autocomplete = $autocomplete ?? 'current-password';
    $required = $required ?? true;
    $placeholder = $placeholder ?? 'Enter your password';
@endphp
<div class="auth-field">
    <label for="{{ $id }}">
        <x-ui.icon name="lock" size="18"/>
        {{ $label }}
    </label>
    <div class="auth-password">
        <input id="{{ $id }}" name="{{ $id }}" type="password" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" @required($required)>
        <button class="auth-toggle" type="button" data-password-toggle aria-controls="{{ $id }}" aria-pressed="false" aria-label="Show password">
            <x-ui.icon name="eye" size="18"/>
        </button>
    </div>
</div>
