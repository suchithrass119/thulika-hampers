@if ($errors->any())
    <p class="m42-alert" role="alert">{{ $errors->first() }}</p>
@endif
<form method="post" action="{{ route('login') }}" class="m42-form" data-m42-enter>
    @csrf
    <div class="m42-field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
    </div>
    <div class="m42-field">
        <label for="password">Password</label>
        <div class="m42-password">
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="m42-toggle" type="button" data-password-toggle aria-controls="password" aria-pressed="false" aria-label="Show password">
                <x-ui.icon name="eye" size="18"/>
            </button>
        </div>
    </div>
    <label class="m42-remember">
        <input type="checkbox" name="remember" value="1">
        Remember me
    </label>
    <button class="m42-submit" type="submit">Sign in</button>
</form>
<p class="m42-help"><a href="{{ route('password.request') }}">Forgot password</a></p>
