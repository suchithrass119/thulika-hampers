@extends('admin.layout')

@section('title', 'Dashboard')
@section('body-class', 'admin-suite')

@push('head')
    @vite(['resources/js/dashboard.js'])
@endpush

@section('content')
    <div class="suite">
        <header class="suite-welcome" data-suite-enter>
            <div>
                <h1>{{ $greeting }}, {{ $administratorName }}</h1>
                <p>Here's what's happening at Thulika Hampers today.</p>
            </div>
            <p class="suite-welcome__date">
                <x-ui.icon name="calendar-heart" size="16"/>
                <time datetime="{{ now()->timezone(config('app.timezone'))->toDateString() }}">{{ $todayLabel }}</time>
            </p>
            <svg class="suite-welcome__spray" viewBox="0 0 120 48" aria-hidden="true" focusable="false">
                <path d="M8 40c18-2 28-14 34-28 8 10 18 16 32 18-10 4-18 10-22 18-8-8-20-10-44-8z"></path>
                <path d="M62 18c10-8 22-10 36-6-8 8-12 16-12 26-8-6-16-12-24-20z"></path>
            </svg>
        </header>

        @if ($demoProducts > 0)
            <p class="suite-note">This catalogue includes {{ $demoProducts }} demonstration products. Figures are local sample data, not live sales.</p>
        @endif

        <section class="suite-kpis" aria-label="Catalogue totals">
            <a class="suite-kpi suite-kpi--primary" href="{{ route('admin.products.index') }}" data-suite-enter>
                <span class="suite-kpi__icon"><x-ui.icon name="package"/></span>
                <span class="suite-kpi__label">Total products</span>
                <strong>{{ $totalProducts }}</strong>
                <span class="suite-kpi__hint">Open catalogue</span>
                <svg class="suite-kpi__curve" viewBox="0 0 120 36" aria-hidden="true"><path d="M0 28c18-2 28-16 46-14s24 16 40 10 22-16 34-18"></path></svg>
            </a>
            <a class="suite-kpi" href="{{ route('admin.products.index', ['status' => 'active']) }}" data-suite-enter>
                <span class="suite-kpi__icon"><x-ui.icon name="gift"/></span>
                <span class="suite-kpi__label">Active products</span>
                <strong>{{ $activeProducts }}</strong>
                <span class="suite-kpi__hint">Published hampers</span>
                <svg class="suite-kpi__curve" viewBox="0 0 120 36" aria-hidden="true"><path d="M0 24c16 6 26-10 42-8s22 14 38 8 24-14 40-10"></path></svg>
            </a>
            <a class="suite-kpi" href="{{ route('admin.categories.index') }}" data-suite-enter>
                <span class="suite-kpi__icon"><x-ui.icon name="folder-tree"/></span>
                <span class="suite-kpi__label">Categories</span>
                <strong>{{ $totalCategories }}</strong>
                <span class="suite-kpi__hint">Manage categories</span>
                <svg class="suite-kpi__curve" viewBox="0 0 120 36" aria-hidden="true"><path d="M0 26c20-8 30 4 46 0s24-16 40-8 22 10 34 4"></path></svg>
            </a>
            <a class="suite-kpi" href="{{ route('admin.collections.index') }}" data-suite-enter>
                <span class="suite-kpi__icon"><x-ui.icon name="layers"/></span>
                <span class="suite-kpi__label">Collections</span>
                <strong>{{ $totalCollections }}</strong>
                <span class="suite-kpi__hint">Manage collections</span>
                <svg class="suite-kpi__curve" viewBox="0 0 120 36" aria-hidden="true"><path d="M0 22c14 8 28-6 44-2s26 12 40 4 22-12 36-8"></path></svg>
            </a>
        </section>

        <section class="suite-analytics">
            <article class="suite-panel" data-suite-enter>
                <div class="suite-panel__head">
                    <div>
                        <h2>Catalogue overview</h2>
                        <p>Product counts by category, from the live catalogue.</p>
                    </div>
                    <a href="{{ route('admin.categories.index') }}">View all →</a>
                </div>
                @if ($categoryBars->isEmpty())
                    <p class="suite-empty">No categories are available yet.</p>
                @else
                    <div class="suite-bars" role="img" aria-label="Products by category">
                        @foreach ($categoryBars as $bar)
                            <a class="suite-bar" href="{{ $bar['href'] }}">
                                <svg viewBox="0 0 36 92" aria-hidden="true">
                                    <rect class="suite-bar__track" x="8" y="4" width="20" height="72" rx="6"></rect>
                                    <rect class="suite-bar__fill" x="8" y="{{ 76 - ($bar['count'] > 0 ? max(10, (int) round($bar['percent'] * 0.72)) : 0) }}" width="20" height="{{ $bar['count'] > 0 ? max(10, (int) round($bar['percent'] * 0.72)) : 0 }}" rx="6"></rect>
                                </svg>
                                <span>{{ $bar['label'] }}</span>
                                <strong>{{ $bar['count'] }}</strong>
                            </a>
                        @endforeach
                    </div>
                    <ul class="suite-legend">
                        @foreach ($stockChart['slices'] as $slice)
                            <li><span class="suite-swatch suite-swatch--{{ $slice['tone'] }}"></span>{{ $slice['label'] }} {{ $slice['count'] }}</li>
                        @endforeach
                    </ul>
                @endif
            </article>

            <article class="suite-panel" data-suite-enter>
                <div class="suite-panel__head">
                    <div>
                        <h2>Featured hampers</h2>
                        <p>Active featured products and current prices.</p>
                    </div>
                    <a href="{{ route('admin.products.index') }}">View all →</a>
                </div>
                @forelse ($featuredProducts as $product)
                    <a class="suite-product" href="{{ $product['showUrl'] }}">
                        @if ($product['image'])
                            <img src="{{ $product['image'] }}" alt="" width="56" height="56">
                        @else
                            <span class="suite-product__placeholder" aria-hidden="true"></span>
                        @endif
                        <span>
                            <strong>{{ $product['name'] }}</strong>
                            <em>{{ $product['featured'] ? 'Featured' : 'Catalogue' }} · {{ $product['availability'] }}</em>
                        </span>
                        <b>{{ $product['price'] }}</b>
                    </a>
                @empty
                    <p class="suite-empty">No featured products yet.</p>
                @endforelse
            </article>

            <article class="suite-panel" data-suite-enter>
                <div class="suite-panel__head">
                    <div>
                        <h2>Low-stock alerts</h2>
                        <p>Remaining stock from inventory records.</p>
                    </div>
                    <a href="{{ route('admin.inventory.index') }}">View all →</a>
                </div>
                @forelse ($lowStockItems->concat($soldOutItems)->take(4) as $item)
                    <a class="suite-product" href="{{ $item['inventoryUrl'] }}">
                        @if ($item['image'])
                            <img src="{{ $item['image'] }}" alt="" width="56" height="56">
                        @else
                            <span class="suite-product__placeholder" aria-hidden="true"></span>
                        @endif
                        <span>
                            <strong>{{ $item['name'] }}</strong>
                            <em class="suite-stock suite-stock--{{ $item['availabilityKey'] }}">{{ $item['madeToOrder'] ? 'Made to order' : $item['stock'].' left' }}</em>
                        </span>
                    </a>
                @empty
                    <p class="suite-empty">No low-stock or sold-out products.</p>
                @endforelse
            </article>
        </section>

        <section class="suite-lower">
            <article class="suite-panel" data-suite-enter>
                <div class="suite-panel__head">
                    <h2>Quick actions</h2>
                </div>
                <div class="suite-actions">
                    <a href="{{ route('admin.products.create') }}"><x-ui.icon name="package"/><span>Add product</span></a>
                    <a href="{{ route('admin.categories.create') }}"><x-ui.icon name="folder-tree"/><span>Add category</span></a>
                    <a href="{{ route('admin.occasions.create') }}"><x-ui.icon name="calendar-heart"/><span>Add occasion</span></a>
                    <a href="{{ route('admin.collections.create') }}"><x-ui.icon name="layers"/><span>Add collection</span></a>
                    <a href="{{ route('admin.inventory.index') }}"><x-ui.icon name="boxes"/><span>Manage inventory</span></a>
                </div>
            </article>

            <article class="suite-panel" data-suite-enter>
                <div class="suite-panel__head">
                    <h2>Recent activity</h2>
                    <a href="{{ route('admin.products.index') }}">View all →</a>
                </div>
                @if ($recentActivity->isEmpty())
                    <p class="suite-empty">No catalogue activity has been recorded yet.</p>
                @else
                    <ol class="suite-timeline">
                        @foreach ($recentActivity as $entry)
                            <li>
                                <span class="suite-timeline__icon"><x-ui.icon :name="$entry['icon']" size="14"/></span>
                                <div>
                                    <p>{{ $entry['label'] }}@if ($entry['detail']) · {{ $entry['detail'] }}@endif</p>
                                    <time datetime="{{ $entry['datetime'] }}" title="{{ $entry['stamp'] }}">{{ $entry['when'] }}</time>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </article>
        </section>
    </div>
@endsection
