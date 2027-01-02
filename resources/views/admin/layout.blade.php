<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<a class="skip-link" href="#main">Skip to content</a>
<header class="admin-header wrap">
    <a href="{{ route('admin.dashboard') }}">Thulika admin</a>
    <nav aria-label="Admin">
        <a href="{{ route('admin.products.index') }}">Products</a>
        <a href="{{ route('admin.categories.index') }}">Categories</a>
        <a href="{{ route('shop.index') }}">View shop</a>
    </nav>
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn--secondary" type="submit">Sign out</button>
    </form>
</header>
<main id="main" class="wrap admin-main">
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    @yield('content')
</main>
</body>
</html>
