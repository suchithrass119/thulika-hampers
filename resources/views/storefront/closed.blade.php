<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="stage" data-direction="timeless">
    <main class="grid min-h-dvh place-content-center gap-4 px-6 text-center">
        <h1 class="text-title">{{ config('app.name') }}</h1>
        <p>Thoughtfully Curated. Beautifully Gifted.</p>
        <p class="text-small text-muted">The storefront is not open.</p>
    </main>
</body>
</html>
