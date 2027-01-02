@extends('admin.layout')

@section('title', 'Dashboard B preview')
@section('body-class', 'm42-dash m42-dash-b'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/dashboards.css', 'resources/js/m004-2.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview B</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    <header class="m42-lux__banner" data-m42-enter>
        <p class="m42-kicker">{{ now()->timezone(config('app.timezone'))->format('l, d F Y') }}</p>
        <h1>Welcome, {{ auth()->user()?->name }}</h1>
        <p>A private view of the Thulika Hampers catalogue.</p>
    </header>
    <div class="m42-lux__stats">
        <article><span>Products</span><strong>{{ $totalProducts }}</strong></article>
        <article><span>Active</span><strong>{{ $activeProducts }}</strong></article>
        <article><span>Featured</span><strong>{{ $featuredCount }}</strong></article>
        <article><span>Collections</span><strong>{{ $totalCollections }}</strong></article>
        <article><span>Low stock</span><strong>{{ $lowStockProducts }}</strong></article>
    </div>
    <section class="m42-lux__photos">
        <h2>Catalogue overview</h2>
        <div class="m42-lux__strip">
            @foreach ($recentProducts as $product)
                <a class="m42-lux__tile" href="{{ route('admin.products.show', $product) }}">
                    @if ($product->primaryImage)
                        <img src="{{ $product->primaryImage->url('card') }}" alt="{{ $product->name }}" width="320" height="240">
                    @endif
                    <span>{{ $product->name }}@if ($product->is_demo) (sample)@endif</span>
                </a>
            @endforeach
        </div>
    </section>
    <div class="m42-lux__grid">
        <section class="admin-card">
            <h2>Featured product overview</h2>
            <ul class="m42-plain">
                @forelse ($featuredProducts as $product)
                    <li><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a><span>{{ $product->status->value }}</span></li>
                @empty
                    <li>No featured products.</li>
                @endforelse
            </ul>
        </section>
        <section class="admin-card">
            <h2>Collection overview</h2>
            <ul class="m42-plain">
                @foreach ($collections as $collection)
                    <li><a href="{{ route('admin.collections.show', $collection) }}">{{ $collection->name }}</a><span>{{ $collection->products_count }} products</span></li>
                @endforeach
            </ul>
        </section>
        <section class="admin-card">
            <h2>Inventory alerts</h2>
            @forelse ($lowStockItems as $product)
                <p class="m42-alert-line">{{ $product->name }} has {{ $product->defaultVariant?->stock_on_hand }} remaining.</p>
            @empty
                <p>No inventory alerts.</p>
            @endforelse
            @if ($outOfStockProducts > 0)
                <p class="m42-alert-line">{{ $outOfStockProducts }} products are sold out.</p>
            @endif
        </section>
    </div>
    <section class="admin-card">
        <h2>Recent activity timeline</h2>
        <ol class="m42-timeline">
            @foreach ($recentActivity as $entry)
                <li>
                    <time>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</time>
                    <span>{{ $entry->action }}</span>
                </li>
            @endforeach
        </ol>
    </section>
    <section class="admin-card">
        <h2>Quick actions</h2>
        <div class="admin-actions">
            <x-admin.button :href="route('admin.products.create')">Add product</x-admin.button>
            <x-admin.button :href="route('admin.categories.create')">Add category</x-admin.button>
            <x-admin.button :href="route('admin.occasions.create')">Add occasion</x-admin.button>
            <x-admin.button :href="route('admin.collections.create')">Add collection</x-admin.button>
            <x-admin.button variant="ghost" :href="route('admin.inventory.index')">View inventory</x-admin.button>
        </div>
    </section>
@endsection
