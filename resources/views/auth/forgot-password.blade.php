<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Reset password | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<main class="admin-auth wrap">
    <h1>Reset password</h1>
    <p>If the address belongs to an administrator, a reset link is written to the local mail log.</p>
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    <form method="post" action="{{ route('password.email') }}" class="admin-form">
        @csrf
        <x-ui.field id="email" label="Email" type="email" value="{{ old('email') }}" required/>
        <x-ui.button type="submit">Send reset link</x-ui.button>
    </form>
</main>
</body>
</html>
