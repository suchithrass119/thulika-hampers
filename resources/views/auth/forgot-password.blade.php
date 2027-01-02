@extends('auth.layout')

@section('title', 'Reset password')

@section('content')
    <h1>Reset password</h1>
    <p class="auth-lede">If the address belongs to an administrator, a reset link is written to the local mail log.</p>
    @if (session('status'))
        <p class="auth-status" role="status">{{ session('status') }}</p>
    @endif
    @include('auth.partials.errors')
    <form method="post" action="{{ route('password.email') }}" class="auth-form" data-auth-enter>
        @csrf
        <div class="auth-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
        </div>
        <button class="auth-submit" type="submit">Send reset link</button>
    </form>
    <p class="auth-help"><a href="{{ route('login') }}">Back to sign in</a></p>
@endsection
