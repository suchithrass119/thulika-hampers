@extends('auth.layout')

@section('title', 'Choose a new password')

@section('content')
    <h1>Choose a new password</h1>
    <p class="auth-lede">Set a new administrator password, then sign in again.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('password.update') }}" class="auth-form" data-auth-enter>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="auth-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" autocomplete="username" required>
        </div>
        @include('auth.partials.password-field', ['id' => 'password', 'label' => 'New password', 'autocomplete' => 'new-password'])
        @include('auth.partials.password-field', ['id' => 'password_confirmation', 'label' => 'Confirm password', 'autocomplete' => 'new-password'])
        <button class="auth-submit" type="submit">Save password</button>
    </form>
@endsection
