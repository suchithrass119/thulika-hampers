@extends('auth.layout')

@section('title', 'Administrator sign in')

@section('content')
    <h1>Administrator sign in</h1>
    <p class="auth-lede">Public registration is closed. Accounts are created only with the local administrator command.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('login') }}" class="auth-form" data-auth-enter>
        @csrf
        <div class="auth-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
        </div>
        @include('auth.partials.password-field', ['id' => 'password', 'label' => 'Password'])
        <label class="auth-remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>
        <button class="auth-submit" type="submit">Sign in</button>
    </form>
    <p class="auth-help"><a href="{{ route('password.request') }}">Forgot password</a></p>
@endsection
