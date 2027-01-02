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
<header class="auth-skip-wrap">
    <a class="auth-skip" href="#main">Skip to content</a>
</header>
<div class="auth-split">
    <section class="auth-split__art" aria-label="Thulika Hampers">
        <x-ui.picture class="auth-split__photo" name="auth-royal" alt="" sizes="(min-width: 48rem) 54vw, 100vw" eager/>
        <div class="auth-split__veil"></div>
        <div class="auth-brand" data-auth-brand>
            <span class="auth-brand__mark"><x-ui.icon name="gift" size="28"/></span>
            <img class="auth-brand__logo" src="{{ asset('brand/brush-wordmark-dark.svg') }}" alt="Thulika Hampers" width="240" height="93">
            <span class="auth-brand__rule" aria-hidden="true"></span>
            <p class="auth-brand__tagline">Curated gifts for<br>every special moment</p>
        </div>
    </section>
    <main id="main" class="auth-split__panel">
        <img class="auth-logo" data-auth-logo src="{{ asset('brand/brush-wordmark-light.svg') }}" alt="Thulika Hampers" width="220" height="85">
        @yield('content')
        @include('auth.partials.secure')
    </main>
</div>
</body>
</html>
