@extends('admin.layout')

@section('title', 'Dashboard G preview')
@section('body-class', 'm42-dash m42-dash-g'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/preview-chrome.css', 'resources/css/m004-2/dashboard-g.css', 'resources/js/dashboard-preview.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview G</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    <div class="erp">
        <header class="erp-toolbar">
            <h1>Catalogue operations</h1>
            <nav aria-label="Quick management">
                <a href="{{ route('admin.products.create') }}">New product</a>
                <a href="{{ route('admin.categories.create') }}">New category</a>
                <a href="{{ route('admin.occasions.create') }}">New occasion</a>
                <a href="{{ route('admin.collections.create') }}">New collection</a>
                <a href="{{ route('admin.inventory.index') }}">Stock ledger</a>
            </nav>
        </header>
        <ul class="erp-kpis">
            <li><span>Products</span><strong>{{ $totalProducts }}</strong></li>
            <li><span>Active</span><strong>{{ $activeProducts }}</strong></li>
            <li><span>Categories</span><strong>{{ $totalCategories }}</strong></li>
            <li><span>Occasions</span><strong>{{ $totalOccasions }}</strong></li>
            <li><span>Collections</span><strong>{{ $totalCollections }}</strong></li>
            <li><span>Low stock</span><strong>{{ $lowStockProducts }}</strong></li>
            <li><span>Sold out</span><strong>{{ $outOfStockProducts }}</strong></li>
        </ul>
        <div class="erp-split">
            <section>
                <h2>Inventory overview</h2>
                <table>
                    <thead><tr><th>SKU</th><th>Product</th><th>On hand</th><th>Threshold</th><th>Availability</th></tr></thead>
                    <tbody>
                        @foreach ($inventoryRows as $product)
                            @php
                                $variant = $product->defaultVariant;
                                $availability = $variant?->availability()->value;
                            @endphp
                            <tr>
                                <td>{{ $variant?->sku }}</td>
                                <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></td>
                                <td>{{ $variant?->made_to_order ? '—' : $variant?->stock_on_hand }}</td>
                                <td>{{ $variant?->low_stock_threshold }}</td>
                                <td>{{ str_replace('_', ' ', (string) $availability) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
            <aside>
                <h2>Low-stock monitoring</h2>
                <table>
                    <thead><tr><th>Product</th><th>Left</th></tr></thead>
                    <tbody>
                        @forelse ($lowStockItems as $product)
                            <tr>
                                <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></td>
                                <td>{{ $product->defaultVariant?->stock_on_hand }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2">No low-stock products.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <h2>Category index</h2>
                <ul class="erp-index">
                    @foreach ($categories as $category)
                        <li><a href="{{ route('admin.categories.show', $category) }}">{{ $category->name }}</a><span>{{ $category->products_count }}</span></li>
                    @endforeach
                </ul>
            </aside>
        </div>
        <section>
            <h2>Recent product updates</h2>
            <table>
                <thead><tr><th>Product</th><th>Status</th><th>Updated</th><th>Stock</th></tr></thead>
                <tbody>
                    @foreach ($recentlyUpdated as $product)
                        <tr>
                            <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></td>
                            <td>{{ $product->status->value }}</td>
                            <td>{{ $product->updated_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                            <td>{{ $product->defaultVariant?->stock_on_hand }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection
