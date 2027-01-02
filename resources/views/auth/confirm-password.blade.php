@extends('auth.layout')

@section('title', 'Confirm password')

@section('content')
    <h1>Confirm password</h1>
    @include('auth.partials.ornament')
    <p class="auth-kicker">Administrator security</p>
    <p class="auth-lede">Two-factor changes need the current administrator password.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('password.confirm.store') }}" class="auth-form" data-auth-enter data-auth-form>
        @csrf
        @include('auth.partials.password-field', ['id' => 'password', 'label' => 'Password'])
        <button class="auth-submit" type="submit" data-auth-submit>
            <span data-auth-submit-label>Confirm</span>
            <x-ui.icon name="arrow-right" size="18"/>
        </button>
    </form>
@endsection
