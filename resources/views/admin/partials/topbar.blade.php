<header class="admin-topbar">
    <button class="admin-iconbtn" type="button" data-admin-nav-toggle aria-controls="admin-sidebar" aria-expanded="false" aria-label="Toggle sidebar">
        <x-ui.icon name="menu"/>
    </button>
    <p class="admin-topbar__title">Thulika Hampers — Administration</p>
    <div class="admin-profile-menu" data-admin-profile>
        <button class="admin-iconbtn" type="button" data-admin-profile-toggle aria-expanded="false" aria-haspopup="true" aria-label="Administrator account">
            <span class="admin-topbar__avatar">{{ strtoupper(substr((string) auth()->user()?->name, 0, 1)) }}</span>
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
