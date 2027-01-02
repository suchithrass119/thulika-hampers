@extends('auth.layout')

@section('title', 'Choose a new password')

@section('content')
    <h1>Choose a new password</h1>
    @include('auth.partials.ornament')
    <p class="auth-kicker">Administrator recovery</p>
    <p class="auth-lede">Set a new administrator password, then sign in again.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('password.update') }}" class="auth-form" data-auth-enter data-auth-form>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        @include('auth.partials.email-field', ['value' => $request->email])
        @include('auth.partials.password-field', ['id' => 'password', 'label' => 'New password', 'placeholder' => 'Enter a new password', 'autocomplete' => 'new-password'])
        @include('auth.partials.password-field', ['id' => 'password_confirmation', 'label' => 'Confirm password', 'placeholder' => 'Confirm the new password', 'autocomplete' => 'new-password'])
        <button class="auth-submit" type="submit" data-auth-submit>
            <span data-auth-submit-label>Save password</span>
            <x-ui.icon name="arrow-right" size="18"/>
        </button>
    </form>
@endsection
