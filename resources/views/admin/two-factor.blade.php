<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Two-factor setup | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body class="stage admin-body" data-direction="timeless">
<main class="admin-auth">
    <h1>Two-factor authentication</h1>
    <p>Administrator catalogue pages stay closed until two-factor authentication is confirmed.</p>
    @if (session('status'))
        @php
            $statusMessages = [
                'two-factor-authentication-enabled' => 'Scan the QR code, then confirm a current authentication code.',
                'two-factor-authentication-confirmed' => 'Two-factor authentication is confirmed.',
                'recovery-codes-generated' => 'New recovery codes were generated.',
            ];
        @endphp
        <p role="status">{{ $statusMessages[session('status')] ?? session('status') }}</p>
    @endif
    @if ($errors->any())
        <p class="admin-alert admin-alert--error" role="alert">{{ $errors->first() }}</p>
    @endif

    @if (! $enabled)
        <form method="post" action="{{ url('/user/two-factor-authentication') }}">
            @csrf
            <button class="admin-btn" type="submit">Start two-factor setup</button>
        </form>
        @if ($user->two_factor_secret)
            <p>Scan this code with an authenticator app, then confirm a current code.</p>
            <img class="admin-qr" src="data:image/svg+xml;base64,{{ base64_encode($user->twoFactorQrCodeSvg()) }}" alt="Two-factor QR code" width="192" height="192">
            <form method="post" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="admin-form">
                @csrf
                <x-ui.field id="code" label="Authentication code" inputmode="numeric" required/>
                <button class="admin-btn" type="submit">Confirm</button>
            </form>
            <h2>Recovery codes</h2>
            <ul>
                @foreach ($user->recoveryCodes() as $code)
                    <li>{{ $code }}</li>
                @endforeach
            </ul>
        @endif
    @else
        <p>Two-factor authentication is on.</p>
        <p><a href="{{ route('admin.dashboard') }}">Open administration</a></p>
    @endif

    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="admin-btn admin-btn--ghost" type="submit">Sign out</button>
    </form>
</main>
</body>
</html>
