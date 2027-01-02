<div class="auth-field">
    <label for="email">
        <x-ui.icon name="mail" size="18"/>
        Email address
    </label>
    <input id="email" name="email" type="email" value="{{ old('email', $value ?? '') }}" placeholder="Enter your email" autocomplete="username" required>
</div>
