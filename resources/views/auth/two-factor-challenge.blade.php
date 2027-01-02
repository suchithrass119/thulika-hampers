@extends('auth.layout')

@section('title', 'Two-factor check')

@section('content')
    <h1>Two-factor check</h1>
    @include('auth.partials.ornament')
    <p class="auth-kicker">Administrator sign in</p>
    <p class="auth-lede">Enter an authentication code, or use a recovery code if you cannot open your authenticator.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('two-factor.login') }}" class="auth-form" data-auth-enter data-auth-form>
        @csrf
        <div class="auth-field">
            <label for="code">
                <x-ui.icon name="lock" size="16"/>
                Authentication code
            </label>
            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" placeholder="Enter your authentication code">
        </div>
        <div class="auth-field">
            <label for="recovery_code">
                <x-ui.icon name="shield" size="16"/>
                Or a recovery code
            </label>
            <input id="recovery_code" name="recovery_code" autocomplete="one-time-code" placeholder="Enter a recovery code">
        </div>
        <button class="auth-submit" type="submit" data-auth-submit>
            <span data-auth-submit-label>Continue</span>
            <x-ui.icon name="arrow-right" size="18"/>
        </button>
    </form>
@endsection
