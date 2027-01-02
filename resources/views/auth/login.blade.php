@extends('auth.layout')

@section('title', 'Administrator sign in')

@section('content')
    <h1>Welcome Back</h1>
    @include('auth.partials.ornament')
    <p class="auth-subtitle">Administrator sign in</p>
    <p class="auth-lede">Access your Thulika Hampers administration portal.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('login') }}" class="auth-form" data-auth-enter data-auth-form>
        @csrf
        @include('auth.partials.email-field')
        @include('auth.partials.password-field', ['id' => 'password', 'label' => 'Password'])
        <div class="auth-options">
            <label class="auth-remember">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>
            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button class="auth-submit" type="submit" data-auth-submit>
            <span data-auth-submit-label>Sign In</span>
            <x-ui.icon name="arrow-right" size="18"/>
        </button>
    </form>
@endsection
