<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login C preview | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/m004-2/login-c.css', 'resources/js/m004-2.js'])
</head>
<body class="m42-login m42-login-c @if($device) m42-force-{{ $device }} @endif">
<a class="m42-skip" href="#main">Skip to content</a>
<p class="m42-preview-note">Preview only. The official sign-in page is unchanged. <a href="{{ route('dev.m004-2') }}">Back to comparison</a></p>
<span class="m42-minimal__mark" aria-hidden="true"></span>
<main id="main" class="m42-minimal__card" data-m42-enter>
    <img class="m42-logo" src="{{ asset('brand/brush-wordmark-light.svg') }}" alt="Thulika Hampers" width="200" height="58">
    <h1>Administrator sign in</h1>
    <p class="m42-lede">A private entrance for the Thulika Hampers catalogue.</p>
    @include('dev.m004-2.partials.login-form')
</main>
</body>
</html>
