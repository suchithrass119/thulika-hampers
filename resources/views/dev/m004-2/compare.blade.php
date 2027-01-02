<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>M004.2A design comparison | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/m004-2/compare.css'])
</head>
<body class="m42-compare">
<a class="m42-skip" href="#main">Skip to content</a>
<header class="m42-compare__hero">
    <p class="m42-kicker">M004.2A preview</p>
    <h1>Dashboard alternatives</h1>
    <p>Login Design A is the official sign-in design. Dashboard Designs A, B and C were rejected. The current dashboard remains in use until a replacement is approved. Dashboard previews require administrator sign-in and two-factor authentication.</p>
</header>
<main id="main">
    <section aria-labelledby="login-heading">
        <h2 id="login-heading">Official sign-in</h2>
        <article class="m42-compare__card">
            <p class="m42-kicker">Login A approved</p>
            <h3>Luxury Split Screen</h3>
            <p>The official authentication screens now use the approved split-screen design.</p>
            <div class="m42-compare__links">
                <a class="m42-btn" href="{{ route('login') }}">Open official sign-in</a>
            </div>
        </article>
    </section>
    <section aria-labelledby="dashboard-heading">
        <h2 id="dashboard-heading">Dashboard designs</h2>
        <p>These previews stay behind administrator authentication. They show live catalogue figures, not sales statistics. The official dashboard is unchanged.</p>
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
