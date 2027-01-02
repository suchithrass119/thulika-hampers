@extends('admin.layout')

@section('title', 'Account settings')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Account settings</span>
@endsection

@section('content')
    <x-admin.titlebar title="Account settings"/>
    <section class="admin-card">
        <p>Name: {{ $user->name }}</p>
        <p>Email: {{ $user->email }}</p>
        <p>Role: {{ $user->role->value }}</p>
    </section>
    <form class="admin-form" method="post" action="{{ route('user-password.update') }}" data-admin-busy>
        @csrf
        @method('PUT')
        <section>
            <h2>Change password</h2>
            <x-ui.field id="current_password" label="Current password" type="password" autocomplete="current-password" required/>
            <x-ui.field id="password" label="New password" type="password" autocomplete="new-password" required/>
            <x-ui.field id="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" required/>
            <button class="admin-btn" type="submit">Update password</button>
        </section>
    </form>
@endsection
