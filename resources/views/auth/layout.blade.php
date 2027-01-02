<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/auth.css', 'resources/js/auth.js'])
</head>
<body class="auth-body" data-direction="timeless">
<a class="auth-skip" href="#main">Skip to content</a>
<div class="auth-split">
    <section class="auth-split__art" aria-hidden="true">
        <x-ui.picture class="auth-split__photo" name="hero" alt="" sizes="(min-width: 64rem) 50vw, 100vw" eager/>
        <div class="auth-split__veil"></div>
        <div class="auth-split__caption" data-auth-enter>
            <p class="auth-kicker">Thulika Hampers</p>
            <p class="auth-split__line">Thoughtful gifts, prepared with care.</p>
        </div>
    </section>
    <main id="main" class="auth-split__panel">
        <img class="auth-logo" src="{{ asset('brand/brush-wordmark-light.svg') }}" alt="Thulika Hampers" width="220" height="64">
        @yield('content')
    </main>
</div>
</body>
</html>
