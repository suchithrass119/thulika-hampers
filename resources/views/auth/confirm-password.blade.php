@extends('auth.layout')

@section('title', 'Confirm password')

@section('content')
    <h1>Confirm password</h1>
    <p class="auth-lede">Two-factor changes need the current administrator password.</p>
    @include('auth.partials.errors')
    <form method="post" action="{{ route('password.confirm.store') }}" class="auth-form" data-auth-enter>
        @csrf
        @include('auth.partials.password-field', ['id' => 'password', 'label' => 'Password'])
        <button class="auth-submit" type="submit">Confirm</button>
    </form>
@endsection
