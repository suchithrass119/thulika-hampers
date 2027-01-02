@php
    $admin = auth()->user();
    $suiteTitle = request()->routeIs('admin.dashboard')
        ? 'Dashboard K — Royal Luxury Business Suite'
        : 'Royal Luxury Business Suite';
    $searchValue = request()->routeIs('admin.search') && is_string(request('q')) ? request('q') : '';
@endphp
<header class="admin-topbar">
    <button class="admin-iconbtn admin-topbar__menu" type="button" data-admin-nav-toggle aria-controls="admin-sidebar" aria-expanded="false" aria-label="Toggle sidebar">
        <x-ui.icon name="menu"/>
    </button>
    <p class="admin-topbar__title">
        <span class="admin-topbar__rule" aria-hidden="true"></span>
        <span>{{ $suiteTitle }}</span>
        <span class="admin-topbar__rule" aria-hidden="true"></span>
    </p>
    <form class="admin-topbar__search" method="get" action="{{ route('admin.search') }}" role="search">
        <label class="visually-hidden" for="admin-global-search">Search products, categories, collections</label>
        <x-ui.icon name="search" size="16"/>
        <input id="admin-global-search" type="search" name="q" value="{{ $searchValue }}" maxlength="80" placeholder="Search catalogue…" autocomplete="off">
    </form>
    <div class="admin-notify" data-admin-notify>
        <button class="admin-iconbtn" type="button" data-admin-notify-toggle aria-expanded="false" aria-haspopup="true" aria-label="Catalogue alerts{{ $adminAlertCount > 0 ? ', '.$adminAlertCount.' needing attention' : '' }}">
            <x-ui.icon name="bell"/>
            @if ($adminAlertCount > 0)
                <span class="admin-notify__count">{{ $adminAlertCount }}</span>
            @endif
        </button>
        <div class="admin-notify__panel" role="menu">
            <p class="admin-notify__heading">Inventory alerts</p>
            @forelse ($adminAlerts as $alert)
                <a href="{{ $alert['inventoryUrl'] }}" role="menuitem">
                    <strong>{{ $alert['name'] }}</strong>
                    <span>{{ $alert['madeToOrder'] ? 'Made to order' : $alert['stock'].' left' }} · {{ $alert['availability'] }}</span>
                </a>
            @empty
                <p class="admin-notify__empty">No low-stock or sold-out products right now.</p>
            @endforelse
            <a class="admin-notify__all" href="{{ route('admin.inventory.index') }}" role="menuitem">View inventory</a>
        </div>
    </div>
    <div class="admin-profile-menu" data-admin-profile>
        <button class="admin-profile-menu__toggle" type="button" data-admin-profile-toggle aria-expanded="false" aria-haspopup="true" aria-label="Administrator account">
            <span class="admin-topbar__avatar">{{ strtoupper(substr((string) $admin?->name, 0, 1)) }}</span>
            <span class="admin-topbar__admin">{{ explode(' ', (string) $admin?->name)[0] }}</span>
            <x-ui.icon name="chevron-down" size="16"/>
        </button>
        <div class="admin-profile-menu__panel" role="menu">
            <a href="{{ route('admin.account.settings') }}" role="menuitem">Account settings</a>
            <a href="{{ route('admin.account.security') }}" role="menuitem">Account security</a>
            <a href="{{ route('shop.index') }}" role="menuitem">View shop</a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" role="menuitem">Sign out</button>
            </form>
        </div>
    </div>
</header>
