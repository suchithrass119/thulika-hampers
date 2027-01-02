@extends('admin.layout')

@section('title', 'Dashboard D preview')
@section('body-class', 'm42-dash m42-dash-d'.($device ? ' m42-force-'.$device : ''))

@push('head')
    @vite(['resources/css/m004-2/preview-chrome.css', 'resources/css/m004-2/dashboard-d.css', 'resources/js/dashboard-preview.js'])
@endpush

@section('crumbs')
    <span>Dashboard preview D</span>
@endsection

@section('content')
    @include('dev.m004-2.partials.dashboard-banner')
    <div class="cmd">
        <header class="cmd-bar">
            <div>
                <p class="cmd-kicker">{{ now()->timezone(config('app.timezone'))->format('d M Y') }}</p>
                <h1>Catalogue command centre</h1>
            </div>
            <nav class="cmd-actions" aria-label="Quick management">
                <a href="{{ route('admin.products.create') }}">Add product</a>
                <a href="{{ route('admin.inventory.index') }}">Inventory</a>
                <a href="{{ route('admin.categories.create') }}">Add category</a>
            </nav>
        </header>
        <dl class="cmd-kpis">
            <div><dt>Products</dt><dd>{{ $totalProducts }}</dd></div>
            <div><dt>Active</dt><dd>{{ $activeProducts }}</dd></div>
            <div><dt>Draft</dt><dd>{{ $draftProducts }}</dd></div>
            <div><dt>In stock</dt><dd>{{ $inStockProducts }}</dd></div>
            <div><dt>Low stock</dt><dd>{{ $lowStockProducts }}</dd></div>
            <div><dt>Sold out</dt><dd>{{ $outOfStockProducts }}</dd></div>
        </dl>
        <div class="cmd-main">
            <section class="cmd-panel">
                <div class="cmd-panel__head">
                    <h2>Inventory register</h2>
                    <a href="{{ route('admin.inventory.index') }}">Open inventory</a>
                </div>
                <table class="cmd-table">
                    <thead><tr><th>Product</th><th>SKU</th><th>Stock</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($inventoryRows as $product)
                            <tr>
                                <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></td>
                                <td>{{ $product->defaultVariant?->sku }}</td>
                                <td>{{ $product->defaultVariant?->made_to_order ? 'Made to order' : $product->defaultVariant?->stock_on_hand }}</td>
                                <td>{{ $product->status->value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
            <aside class="cmd-watch">
                <h2>Low-stock watch</h2>
                @forelse ($lowStockItems as $product)
                    <p><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a> <strong>{{ $product->defaultVariant?->stock_on_hand }}</strong> left, threshold {{ $product->defaultVariant?->low_stock_threshold }}</p>
                @empty
                    <p>No products are below their low-stock threshold.</p>
                @endforelse
                <h2>Category load</h2>
                <ul>
                    @foreach ($categories as $category)
                        <li><span>{{ $category->name }}</span><strong>{{ $category->products_count }}</strong></li>
                    @endforeach
                </ul>
            </aside>
        </div>
        <section class="cmd-panel">
            <div class="cmd-panel__head">
                <h2>Recent catalogue activity</h2>
            </div>
            <table class="cmd-table">
                <thead><tr><th>When</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach ($recentActivity as $entry)
                        <tr>
                            <td>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                            <td>{{ $entry->action }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection
