<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Two-factor check | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<main class="admin-auth">
    <h1>Two-factor check</h1>
    @if ($errors->any())
        <p class="admin-alert admin-alert--error" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="post" action="{{ route('two-factor.login') }}" class="admin-form">
        @csrf
        <x-ui.field id="code" label="Authentication code" inputmode="numeric" autocomplete="one-time-code"/>
        <x-ui.field id="recovery_code" label="Or a recovery code" autocomplete="one-time-code"/>
        <button class="admin-btn" type="submit">Continue</button>
    </form>
</main>
</body>
</html>
