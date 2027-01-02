<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login A preview | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/m004-2/login-a.css', 'resources/js/m004-2.js'])
</head>
<body class="m42-login m42-login-a @if($device) m42-force-{{ $device }} @endif">
<a class="m42-skip" href="#main">Skip to content</a>
<p class="m42-preview-note">Preview only. The official sign-in page is unchanged. <a href="{{ route('dev.m004-2') }}">Back to comparison</a></p>
<div class="m42-split">
    <section class="m42-split__art" aria-hidden="true">
        <x-ui.picture class="m42-split__photo" name="hero" alt="" sizes="(min-width: 64rem) 50vw, 100vw" eager/>
        <div class="m42-split__veil"></div>
        <div class="m42-split__caption" data-m42-enter>
            <p class="m42-kicker">Thulika Hampers</p>
            <p class="m42-split__line">Thoughtful gifts, prepared with care.</p>
        </div>
    </section>
    <main id="main" class="m42-split__panel">
        <img class="m42-logo" src="{{ asset('brand/brush-wordmark-light.svg') }}" alt="Thulika Hampers" width="220" height="64">
        <h1>Administrator sign in</h1>
        <p class="m42-lede">Public registration is closed. Accounts are created only with the local administrator command.</p>
        @include('dev.m004-2.partials.login-form')
    </main>
</div>
</body>
</html>
