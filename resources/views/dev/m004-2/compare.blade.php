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
    <p class="m42-kicker">M004.2D</p>
    <h1>Official administration design</h1>
    <p>Dashboard Designs A to J were rejected. Dashboard K, Royal Luxury Business Suite, is the official administration dashboard for review. Login A+ remains the authentication design. M004.2D is not approved.</p>
</header>
<main id="main">
    <section aria-labelledby="login-heading">
        <h2 id="login-heading">Official sign-in</h2>
        <article class="m42-compare__card">
            <p class="m42-kicker">Login A+</p>
            <h3>Royal luxury authentication</h3>
            <p>The official authentication screens continue to use Login A+.</p>
            <div class="m42-compare__links">
                <a class="m42-btn" href="{{ route('login') }}">Open official sign-in</a>
            </div>
        </article>
    </section>
    <section aria-labelledby="dashboard-heading">
        <h2 id="dashboard-heading">Official dashboard</h2>
        <article class="m42-compare__card">
            <p class="m42-kicker">Dashboard K</p>
            <h3>Royal Luxury Business Suite</h3>
            <p>The official dashboard uses live catalogue figures. Sales, revenue and customer statistics are not shown until those modules exist.</p>
            <div class="m42-compare__links">
                <a class="m42-btn" href="{{ route('admin.dashboard') }}">Open official dashboard</a>
            </div>
        </article>
    </section>
</main>
</body>
</html>
