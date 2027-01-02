@extends('auth.layout')

@section('title', 'Two-factor setup')

@section('content')
    <h1>Two-factor authentication</h1>
    @include('auth.partials.ornament')
    <p class="auth-kicker">Administrator security</p>
    <p class="auth-lede">Administrator catalogue pages stay closed until two-factor authentication is confirmed.</p>
    @if (session('status'))
        @php
            $statusMessages = [
                'two-factor-authentication-enabled' => 'Scan the QR code, then confirm a current authentication code.',
                'two-factor-authentication-confirmed' => 'Two-factor authentication is confirmed.',
                'recovery-codes-generated' => 'New recovery codes were generated.',
            ];
        @endphp
        <p class="auth-status" role="status">{{ $statusMessages[session('status')] ?? session('status') }}</p>
    @endif
    @include('auth.partials.errors')

    @if (! $enabled)
        <form method="post" action="{{ url('/user/two-factor-authentication') }}" class="auth-form" data-auth-enter data-auth-form>
            @csrf
            <button class="auth-submit" type="submit" data-auth-submit>
                <span data-auth-submit-label>Start two-factor setup</span>
                <x-ui.icon name="arrow-right" size="18"/>
            </button>
        </form>
        @if ($user->two_factor_secret)
            <p class="auth-lede">Scan this code with an authenticator app, then confirm a current code.</p>
            <img class="auth-qr" src="data:image/svg+xml;base64,{{ base64_encode($user->twoFactorQrCodeSvg()) }}" alt="Two-factor QR code" width="192" height="192">
            <form method="post" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="auth-form" data-auth-form>
                @csrf
                <div class="auth-field">
                    <label for="code">
                        <x-ui.icon name="lock" size="16"/>
                        Authentication code
                    </label>
                    <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" placeholder="Enter your authentication code" required>
                </div>
                <button class="auth-submit" type="submit" data-auth-submit>
                    <span data-auth-submit-label>Confirm</span>
                    <x-ui.icon name="arrow-right" size="18"/>
                </button>
            </form>
            <h2>Recovery codes</h2>
            <ul class="auth-codes">
                @foreach ($user->recoveryCodes() as $code)
                    <li>{{ $code }}</li>
                @endforeach
            </ul>
        @endif
    @else
        <p class="auth-lede">Two-factor authentication is on.</p>
        <p class="auth-help"><a href="{{ route('admin.dashboard') }}">Open administration</a></p>
    @endif

    <form method="post" action="{{ route('logout') }}" class="auth-form" data-auth-form>
        @csrf
        <button class="auth-submit auth-submit--quiet" type="submit" data-auth-submit>
            <span data-auth-submit-label>Sign out</span>
        </button>
    </form>
@endsection
