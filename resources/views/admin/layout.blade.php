<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
    @stack('head')
</head>
<body class="stage admin-body @yield('body-class')" data-direction="timeless">
<a class="skip-link" href="#main">Skip to content</a>
<div class="admin-backdrop" data-admin-backdrop></div>
<div class="admin-shell">
    <x-admin.sidebar/>
    <div class="admin-mainwrap">
        <x-admin.topbar/>
        <main id="main" class="admin-content">
            @if (session('status'))
                <x-admin.alert>{{ session('status') }}</x-admin.alert>
            @endif
            @if ($errors->any())
                <x-admin.alert tone="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </x-admin.alert>
            @endif
            @hasSection('crumbs')
                <x-admin.breadcrumbs>@yield('crumbs')</x-admin.breadcrumbs>
            @endif
            @yield('content')
        </main>
        <x-admin.footer/>
    </div>
</div>
</body>
</html>
