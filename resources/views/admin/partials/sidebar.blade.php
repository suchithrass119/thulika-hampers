<aside class="admin-sidebar" id="admin-sidebar" data-admin-sidebar>
    <img class="admin-sidebar__botanical" src="{{ asset('images/admin/sidebar-botanical.webp') }}" alt="" width="78" height="112">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">
        <span class="admin-brand__gift" aria-hidden="true"><x-ui.icon name="gift" size="26"/></span>
        <img class="admin-brand__logo" src="{{ asset('brand/brush-wordmark-dark.svg') }}" alt="Thulika Hampers" width="148" height="58">
    </a>
    <nav class="admin-nav" aria-label="Administration">
        @foreach ($adminNav as $group)
            @php
                $visibleItems = collect($group['items'])->filter(fn (array $item): bool => $item['upcoming'] || ($item['enabled'] && isset($item['route'])));
                $matches = $visibleItems->pluck('match')->flatten()->filter()->values()->all();
                $groupOpen = $matches !== [] && request()->routeIs(...$matches);
            @endphp
            @if ($visibleItems->isEmpty())
                @continue
            @elseif ($group['label'] === 'Overview' && $visibleItems->count() === 1)
                @php $item = $visibleItems->first(); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    data-admin-item="{{ strtolower($item['label']) }}"
                    @if (request()->routeIs(...$item['match'])) aria-current="page" class="is-active" @endif
                >
                    <x-ui.icon :name="$item['icon']" size="18"/>
                    <span class="admin-nav__text">{{ $item['label'] }}</span>
                </a>
            @elseif ($group['label'] === 'Commerce')
                @foreach ($visibleItems as $item)
                    <span class="admin-nav__soon" data-admin-item="{{ strtolower($item['label']) }}">
                        <x-ui.icon :name="$item['icon']" size="18"/>
                        <span class="admin-nav__text">{{ $item['label'] }}</span>
                        <span class="admin-nav__badge">Soon</span>
                    </span>
                @endforeach
            @else
                <div class="admin-nav__group {{ $groupOpen ? 'is-open' : '' }}" data-admin-group>
                    <button class="admin-nav__group-toggle" type="button" data-admin-group-toggle aria-expanded="{{ $groupOpen ? 'true' : 'false' }}">
                        <x-ui.icon :name="$group['label'] === 'Settings' ? 'settings' : 'package'" size="18"/>
                        <span class="admin-nav__text">{{ $group['label'] }}</span>
                        <x-ui.icon name="chevron-right" size="16"/>
                    </button>
                    <div class="admin-nav__children">
                        @foreach ($visibleItems as $item)
                            @if ($item['enabled'] && isset($item['route']))
                                <a
                                    href="{{ route($item['route']) }}"
                                    data-admin-item="{{ strtolower($item['label']) }}"
                                    @if ($item['match'] !== [] && request()->routeIs(...$item['match'])) aria-current="page" class="is-active" @endif
                                >
                                    <x-ui.icon :name="$item['icon']" size="18"/>
                                    <span class="admin-nav__text">{{ $item['label'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </nav>
    <div class="admin-sidebar__art">
        <img src="{{ asset('images/admin/sidebar-gift.webp') }}" alt="" width="172" height="178">
    </div>
</aside>
