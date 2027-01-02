@extends('admin.layout')

@section('title', 'Dashboard C preview')
@section('body-class', 'm42-dash m42-dash-c'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/dashboards.css', 'resources/js/m004-2.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview C</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    <header class="m42-analytics__welcome" data-m42-enter>
        <h1>Catalogue analytics</h1>
        <p>{{ now()->timezone(config('app.timezone'))->format('l, d F Y') }}. Figures come from the local catalogue database.</p>
    </header>
    <div class="m42-analytics__kpis">
        <article><span>Products</span><strong>{{ $totalProducts }}</strong></article>
        <article><span>Active</span><strong>{{ $activeProducts }}</strong></article>
        <article><span>Categories</span><strong>{{ $totalCategories }}</strong></article>
        <article><span>Occasions</span><strong>{{ $totalOccasions }}</strong></article>
        <article><span>In stock</span><strong>{{ $inStockProducts }}</strong></article>
        <article><span>Low stock</span><strong>{{ $lowStockProducts }}</strong></article>
    </div>
    <div class="m42-analytics__grid">
        <section class="admin-card">
            <h2>Product status distribution</h2>
            <ul class="m42-chart">
                @foreach ($statusShare as $row)
                    <li>
                        <span>{{ $row['label'] }} ({{ $row['count'] }})</span>
                        <svg viewBox="0 0 100 8" role="img" aria-label="{{ $row['label'] }} {{ $row['percent'] }} percent">
                            <rect class="m42-meter__track" width="100" height="8" rx="2"></rect>
                            <rect class="m42-meter__fill" width="{{ $row['percent'] }}" height="8" rx="2"></rect>
                        </svg>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="admin-card">
            <h2>Inventory availability</h2>
            <ul class="m42-chart">
                @foreach ($stockShare as $row)
                    <li>
                        <span>{{ $row['label'] }} ({{ $row['count'] }})</span>
                        <svg viewBox="0 0 100 8" role="img" aria-label="{{ $row['label'] }} {{ $row['percent'] }} percent">
                            <rect class="m42-meter__track" width="100" height="8" rx="2"></rect>
                            <rect class="m42-meter__fill m42-meter__fill--wine" width="{{ $row['percent'] }}" height="8" rx="2"></rect>
                        </svg>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="admin-card">
            <h2>Category distribution</h2>
            <ul class="m42-chart">
                @foreach ($categories as $category)
                    <li>
                        <span>{{ $category->name }} ({{ $category->products_count }})</span>
                        <svg viewBox="0 0 100 8" role="img" aria-label="{{ $category->name }} {{ $category->products_count }} products">
                            <rect class="m42-meter__track" width="100" height="8" rx="2"></rect>
                            <rect class="m42-meter__fill" width="{{ $totalProducts > 0 ? (int) round(($category->products_count / $totalProducts) * 100) : 0 }}" height="8" rx="2"></rect>
                        </svg>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
    <section class="admin-card">
        <h2>Low-stock products</h2>
        @if ($lowStockItems->isEmpty())
            <p>No low-stock products.</p>
        @else
            <x-admin.table>
                <thead><tr><th>Product</th><th>SKU</th><th>Stock</th></tr></thead>
                <tbody>
                    @foreach ($lowStockItems as $product)
                        <tr>
                            <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></td>
                            <td>{{ $product->defaultVariant?->sku }}</td>
                            <td>{{ $product->defaultVariant?->stock_on_hand }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
        @endif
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
        <h2>Recent administrator activity</h2>
        <ul class="m42-plain">
            @foreach ($recentActivity as $entry)
                <li><span>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</span><span>{{ $entry->action }}</span></li>
            @endforeach
        </ul>
    </section>
    <section class="admin-card">
        <h2>Quick management shortcuts</h2>
        <div class="admin-actions">
            <x-admin.button :href="route('admin.products.create')">Add product</x-admin.button>
            <x-admin.button :href="route('admin.categories.create')">Add category</x-admin.button>
            <x-admin.button :href="route('admin.occasions.create')">Add occasion</x-admin.button>
            <x-admin.button :href="route('admin.collections.create')">Add collection</x-admin.button>
            <x-admin.button variant="ghost" :href="route('admin.inventory.index')">View inventory</x-admin.button>
        </div>
    </section>
@endsection
