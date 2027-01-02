<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Choose a new password | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<main class="admin-auth wrap">
    <h1>Choose a new password</h1>
    @if ($errors->any())
        <p class="field__error" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="post" action="{{ route('password.update') }}" class="admin-form">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-ui.field id="email" label="Email" type="email" value="{{ old('email', $request->email) }}" required/>
        <x-ui.field id="password" label="New password" type="password" required/>
        <x-ui.field id="password_confirmation" label="Confirm password" type="password" required/>
        <x-ui.button type="submit">Save password</x-ui.button>
    </form>
</main>
</body>
</html>
