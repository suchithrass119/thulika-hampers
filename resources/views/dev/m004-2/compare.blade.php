<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>M004.2 design comparison | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/m004-2/compare.css'])
</head>
<body class="m42-compare">
<a class="m42-skip" href="#main">Skip to content</a>
<header class="m42-compare__hero">
    <p class="m42-kicker">M004.2 preview</p>
    <h1>Login and dashboard alternatives</h1>
    <p>None of these designs has been chosen. The official sign-in page and dashboard remain unchanged. Dashboard previews require administrator sign-in and two-factor authentication.</p>
</header>
<main id="main">
    <section aria-labelledby="login-heading">
        <h2 id="login-heading">Login designs</h2>
        <div class="m42-compare__grid">
            @foreach ($logins as $design)
                <article class="m42-compare__card">
                    <p class="m42-kicker">Login {{ $design->letter() }}</p>
                    <h3>{{ $design->label() }}</h3>
                    <p>{{ $design->idea() }}</p>
                    <div class="m42-compare__links">
                        <a class="m42-btn" href="{{ route('dev.m004-2.login', $design->value) }}">Full-screen preview</a>
                        <a href="{{ route('dev.m004-2.login', ['design' => $design->value, 'device' => 'desktop']) }}">Desktop</a>
                        <a href="{{ route('dev.m004-2.login', ['design' => $design->value, 'device' => 'tablet']) }}">Tablet</a>
                        <a href="{{ route('dev.m004-2.login', ['design' => $design->value, 'device' => 'mobile']) }}">Mobile</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <section aria-labelledby="dashboard-heading">
        <h2 id="dashboard-heading">Dashboard designs</h2>
        <p>These previews stay behind administrator authentication. They show live catalogue figures, not sales statistics.</p>
        <div class="m42-compare__grid">
            @foreach ($dashboards as $design)
                <article class="m42-compare__card">
                    <p class="m42-kicker">Dashboard {{ $design->letter() }}</p>
                    <h3>{{ $design->label() }}</h3>
                    <p>{{ $design->idea() }}</p>
                    <div class="m42-compare__links">
                        <a class="m42-btn" href="{{ route('dev.m004-2.dashboard', $design->value) }}">Full-screen preview</a>
                        <a href="{{ route('dev.m004-2.dashboard', ['design' => $design->value, 'device' => 'desktop']) }}">Desktop</a>
                        <a href="{{ route('dev.m004-2.dashboard', ['design' => $design->value, 'device' => 'tablet']) }}">Tablet</a>
                        <a href="{{ route('dev.m004-2.dashboard', ['design' => $design->value, 'device' => 'mobile']) }}">Mobile</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
</body>
</html>
