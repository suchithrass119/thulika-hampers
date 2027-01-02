@extends('auth.layout')

@section('title', 'Two-factor check')

@section('content')
    <h1>Two-factor check</h1>
    <p class="auth-lede">Enter an authentication code, or use a recovery code if you cannot open your authenticator.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('two-factor.login') }}" class="auth-form" data-auth-enter>
        @csrf
        <div class="auth-field">
            <label for="code">Authentication code</label>
            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code">
        </div>
        <div class="auth-field">
            <label for="recovery_code">Or a recovery code</label>
            <input id="recovery_code" name="recovery_code" autocomplete="one-time-code">
        </div>
        <button class="auth-submit" type="submit">Continue</button>
    </form>
@endsection
