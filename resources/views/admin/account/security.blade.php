@extends('admin.layout')

@section('title', 'Account security')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Account security</span>
@endsection

@section('content')
    <x-admin.titlebar title="Account security"/>
    <section class="admin-card">
        @if ($enabled)
            <p>Two-factor authentication is on for this administrator account.</p>
        @else
            <p>Two-factor authentication is required before catalogue pages open.</p>
        @endif
        <p><a class="admin-btn" href="{{ route('admin.two-factor') }}">Open two-factor setup</a></p>
        <p>Recovery codes and authentication secrets are shown only on the setup page. Do not share them.</p>
    </section>
@endsection
