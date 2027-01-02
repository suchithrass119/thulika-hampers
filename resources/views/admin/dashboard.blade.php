@extends('admin.layout')

@section('title', 'Dashboard')

@section('crumbs')
    <span>Dashboard</span>
@endsection

@section('content')
    <x-admin.titlebar title="Dashboard"/>
    @if ($demoProducts > 0)
        <x-admin.alert>This catalogue includes {{ $demoProducts }} demonstration products. These figures are local sample data, not live sales.</x-admin.alert>
    @endif
    <div class="admin-stats">
        <article class="admin-stat"><span>Total products</span><strong>{{ $totalProducts }}</strong></article>
        <article class="admin-stat"><span>Active products</span><strong>{{ $activeProducts }}</strong></article>
        <article class="admin-stat"><span>Draft products</span><strong>{{ $draftProducts }}</strong></article>
        <article class="admin-stat"><span>Archived products</span><strong>{{ $archivedProducts }}</strong></article>
        <article class="admin-stat"><span>Categories</span><strong>{{ $totalCategories }}</strong></article>
        <article class="admin-stat"><span>Occasions</span><strong>{{ $totalOccasions }}</strong></article>
        <article class="admin-stat"><span>Collections</span><strong>{{ $totalCollections }}</strong></article>
        <article class="admin-stat"><span>In-stock products</span><strong>{{ $inStockProducts }}</strong></article>
        <article class="admin-stat"><span>Out-of-stock products</span><strong>{{ $outOfStockProducts }}</strong></article>
        <article class="admin-stat"><span>Low-stock products</span><strong>{{ $lowStockProducts }}</strong></article>
    </div>
    <section class="admin-card">
        <h2>Quick actions</h2>
        <div class="admin-actions">
            <a class="admin-btn" href="{{ route('admin.products.create') }}">Add product</a>
            <a class="admin-btn" href="{{ route('admin.categories.create') }}">Add category</a>
            <a class="admin-btn" href="{{ route('admin.occasions.create') }}">Add occasion</a>
            <a class="admin-btn" href="{{ route('admin.collections.create') }}">Add collection</a>
            <a class="admin-btn admin-btn--ghost" href="{{ route('admin.inventory.index') }}">View inventory</a>
        </div>
    </section>
    <section class="admin-card">
        <h2>Recently added products</h2>
        @if ($recentProducts->isEmpty())
            <x-admin.empty>No products yet.</x-admin.empty>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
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
                </table>
            </div>
        @endif
    </section>
    <section class="admin-card">
        <h2>Recent catalogue activity</h2>
        @if ($recentActivity->isEmpty())
            <x-admin.empty>No catalogue activity has been recorded yet.</x-admin.empty>
        @else
            <ul>
                @foreach ($recentActivity as $entry)
                    <li>{{ $entry->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }} — {{ $entry->action }}</li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
