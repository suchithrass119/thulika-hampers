<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Administrator sign in | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<main class="admin-auth wrap">
    <h1>Administrator sign in</h1>
    <p>Public registration is closed. Accounts are created only with the local administrator command.</p>
    @if ($errors->any())
        <p class="field__error" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="post" action="{{ route('login') }}" class="admin-form">
        @csrf
        <x-ui.field id="email" label="Email" type="email" value="{{ old('email') }}" autocomplete="username" required/>
        <x-ui.field id="password" label="Password" type="password" autocomplete="current-password" required/>
        <x-ui.button type="submit">Sign in</x-ui.button>
    </form>
    <p><a href="{{ route('password.request') }}">Forgot password</a></p>
</main>
</body>
</html>
