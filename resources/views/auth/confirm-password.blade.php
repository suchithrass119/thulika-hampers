<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Confirm password | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<main class="admin-auth wrap">
    <h1>Confirm password</h1>
    <p>Two-factor changes need the current administrator password.</p>
    @if ($errors->any())
        <p class="field__error" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="post" action="{{ route('password.confirm.store') }}" class="admin-form">
        @csrf
        <x-ui.field id="password" label="Password" type="password" autocomplete="current-password" required/>
        <x-ui.button type="submit">Confirm</x-ui.button>
    </form>
</main>
</body>
</html>
