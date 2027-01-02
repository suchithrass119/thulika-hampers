@php
    $admin = auth()->user();
@endphp
<aside class="admin-sidebar" id="admin-sidebar" data-admin-sidebar>
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">
        <span class="admin-brand__name">Thulika</span>
        <span class="admin-brand__mark">Hampers</span>
    </a>
    <div class="admin-profile">
        <span class="admin-profile__avatar" aria-hidden="true">{{ strtoupper(substr((string) $admin?->name, 0, 1)) }}</span>
        <div>
            <p class="admin-profile__name">{{ $admin?->name }}</p>
            <p class="admin-profile__role">Administrator</p>
        </div>
    </div>
    <div class="admin-search">
        <label class="visually-hidden" for="admin-menu-search">Search menu</label>
        <input id="admin-menu-search" type="search" placeholder="Search menu..." data-admin-menu-search autocomplete="off">
    </div>
    <nav class="admin-nav" aria-label="Administration">
        @foreach ($adminNav as $group)
            <div class="admin-nav__group is-open" data-admin-group>
                <button class="admin-nav__group-toggle" type="button" data-admin-group-toggle aria-expanded="true">
                    <span class="admin-nav__label">{{ $group['label'] }}</span>
                    <x-ui.icon name="chevron-down" size="16"/>
                </button>
                @foreach ($group['items'] as $item)
                    @if ($item['upcoming'])
                        <span class="admin-nav__soon" data-admin-item="{{ strtolower($item['label']) }}">
                            <x-ui.icon :name="$item['icon']" size="18"/>
                            <span class="admin-nav__text">{{ $item['label'] }}</span>
                            <span class="admin-nav__badge">Upcoming</span>
                        </span>
                    @elseif ($item['enabled'] && isset($item['route']))
                        <a
                            href="{{ route($item['route']) }}"
                            data-admin-item="{{ strtolower($item['label']) }}"
                            @if (request()->routeIs(...$item['match'])) aria-current="page" class="is-active" @endif
                        >
                            <x-ui.icon :name="$item['icon']" size="18"/>
                            <span class="admin-nav__text">{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>
</aside>
