{{-- Temporary page proving the stack works. The real homepage is M003. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 antialiased">
    <main class="grid min-h-dvh place-content-center gap-4 px-6 text-center">
        <h1 class="font-serif text-4xl md:text-6xl">{{ config('app.name') }}</h1>
        <p>Thoughtfully Curated. Beautifully Gifted.</p>
        <p class="text-sm text-stone-600">Our storefront is being prepared.</p>
    </main>
</body>
</html>
