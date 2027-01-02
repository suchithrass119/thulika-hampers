@extends('auth.layout')

@section('title', 'Reset password')

@section('content')
    <h1>Reset password</h1>
    @include('auth.partials.ornament')
    <p class="auth-kicker">Administrator recovery</p>
    <p class="auth-lede">Enter your administrator email address. If it belongs to an account, a reset link will be sent.</p>
    @if (session('status'))
        <p class="auth-status" role="status">{{ session('status') }}</p>
    @endif
    @include('auth.partials.errors')
    <form method="post" action="{{ route('password.email') }}" class="auth-form" data-auth-enter data-auth-form>
        @csrf
        @include('auth.partials.email-field')
        <button class="auth-submit" type="submit" data-auth-submit>
            <span data-auth-submit-label>Send reset link</span>
            <x-ui.icon name="arrow-right" size="18"/>
        </button>
    </form>
    <p class="auth-help"><a href="{{ route('login') }}">Back to sign in</a></p>
@endsection
