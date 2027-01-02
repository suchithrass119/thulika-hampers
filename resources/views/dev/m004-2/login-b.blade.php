<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login B preview | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/m004-2/login-b.css', 'resources/js/m004-2.js'])
</head>
<body class="m42-login m42-login-b @if($device) m42-force-{{ $device }} @endif">
<a class="m42-skip" href="#main">Skip to content</a>
<p class="m42-preview-note m42-preview-note--on-deep">Preview only. The official sign-in page is unchanged. <a href="{{ route('dev.m004-2') }}">Back to comparison</a></p>
<div class="m42-royal" aria-hidden="true">
    <span class="m42-royal__glow"></span>
    <span class="m42-royal__pattern"></span>
</div>
<main id="main" class="m42-royal__card" data-m42-enter>
    <img class="m42-logo" src="{{ asset('brand/brush-wordmark-light.svg') }}" alt="Thulika Hampers" width="220" height="64">
    <p class="m42-kicker">Administration</p>
    <h1>Welcome back</h1>
    <p class="m42-lede">Sign in with your administrator account. Two-factor authentication follows.</p>
    @include('dev.m004-2.partials.login-form')
</main>
</body>
</html>
