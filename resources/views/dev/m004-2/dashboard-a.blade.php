@extends('admin.layout')

@section('title', 'Dashboard A preview')
@section('body-class', 'm42-dash m42-dash-a'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/dashboards.css', 'resources/js/m004-2.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview A</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    <header class="m42-exec__welcome" data-m42-enter>
        <div>
            <p class="m42-kicker">{{ now()->timezone(config('app.timezone'))->format('l, d F Y') }}</p>
            <h1>Good day, {{ auth()->user()?->name }}</h1>
            <p>Catalogue operations for Thulika Hampers.</p>
        </div>
        <a class="admin-btn" href="{{ route('admin.products.create') }}">Add product</a>
    </header>
    <div class="m42-exec__stats">
        <article><span>Total products</span><strong>{{ $totalProducts }}</strong></article>
        <article><span>Active</span><strong>{{ $activeProducts }}</strong></article>
        <article><span>Draft</span><strong>{{ $draftProducts }}</strong></article>
        <article><span>Archived</span><strong>{{ $archivedProducts }}</strong></article>
        <article><span>In stock</span><strong>{{ $inStockProducts }}</strong></article>
        <article><span>Low stock</span><strong>{{ $lowStockProducts }}</strong></article>
    </div>
    <div class="m42-exec__grid">
        <section class="admin-card">
            <h2>Product status overview</h2>
            <ul class="m42-meter">
                @foreach ($statusShare as $row)
                    <li>
                        <span>{{ $row['label'] }}</span>
                        <strong>{{ $row['count'] }}</strong>
                        <svg viewBox="0 0 100 6" role="img" aria-label="{{ $row['label'] }} {{ $row['percent'] }} percent">
                            <rect class="m42-meter__track" width="100" height="6"></rect>
                            <rect class="m42-meter__fill" width="{{ $row['percent'] }}" height="6"></rect>
                        </svg>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="admin-card">
            <h2>Category overview</h2>
            <ul class="m42-plain">
                @foreach ($categories as $category)
                    <li><a href="{{ route('admin.categories.show', $category) }}">{{ $category->name }}</a><span>{{ $category->products_count }} products</span></li>
                @endforeach
            </ul>
        </section>
        <section class="admin-card">
            <h2>Inventory summary</h2>
            <ul class="m42-plain">
                <li><span>In stock</span><strong>{{ $inStockProducts }}</strong></li>
                <li><span>Sold out</span><strong>{{ $outOfStockProducts }}</strong></li>
                <li><span>Made to order</span><strong>{{ $madeToOrderProducts }}</strong></li>
                <li><span>Low stock</span><strong>{{ $lowStockProducts }}</strong></li>
            </ul>
        </section>
        <section class="admin-card">
            <h2>Low-stock alerts</h2>
            @if ($lowStockItems->isEmpty())
                <p>No low-stock products.</p>
            @else
                <ul class="m42-plain">
                    @foreach ($lowStockItems as $product)
                        <li><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a><span>{{ $product->defaultVariant?->stock_on_hand }} left</span></li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
    <section class="admin-card">
        <h2>Quick management actions</h2>
        <div class="admin-actions">
            <x-admin.button :href="route('admin.products.create')">Add product</x-admin.button>
            <x-admin.button :href="route('admin.categories.create')">Add category</x-admin.button>
            <x-admin.button :href="route('admin.occasions.create')">Add occasion</x-admin.button>
            <x-admin.button :href="route('admin.collections.create')">Add collection</x-admin.button>
            <x-admin.button variant="ghost" :href="route('admin.inventory.index')">View inventory</x-admin.button>
        </div>
    </section>
    <section class="admin-card">
        <h2>Recently added products</h2>
        <x-admin.table>
            <thead><tr><th>Product</th><th>Status</th><th>Stock</th></tr></thead>
            <tbody>
                @foreach ($recentProducts as $product)
                    <tr>
                        <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a>@if ($product->is_demo) <span class="admin-muted">(sample)</span>@endif</td>
                        <td><x-admin.badge :value="$product->status->value"/></td>
                        <td>{{ $product->defaultVariant?->stock_on_hand }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-admin.table>
    </section>
    <section class="admin-card">
        <h2>Recent catalogue activity</h2>
        <ul class="m42-plain">
            @foreach ($recentActivity as $entry)
                <li><span>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</span><span>{{ $entry->action }}</span></li>
            @endforeach
        </ul>
    </section>
@endsection
