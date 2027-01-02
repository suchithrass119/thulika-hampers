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
        <x-admin.stat label="Total products" :value="$totalProducts"/>
        <x-admin.stat label="Active products" :value="$activeProducts"/>
        <x-admin.stat label="Draft products" :value="$draftProducts"/>
        <x-admin.stat label="Archived products" :value="$archivedProducts"/>
        <x-admin.stat label="Categories" :value="$totalCategories"/>
        <x-admin.stat label="Occasions" :value="$totalOccasions"/>
        <x-admin.stat label="Collections" :value="$totalCollections"/>
        <x-admin.stat label="In-stock products" :value="$inStockProducts"/>
        <x-admin.stat label="Out-of-stock products" :value="$outOfStockProducts"/>
        <x-admin.stat label="Low-stock products" :value="$lowStockProducts"/>
    </div>
    <x-admin.card>
        <h2>Quick actions</h2>
        <div class="admin-actions">
            <x-admin.button :href="route('admin.products.create')">Add product</x-admin.button>
            <x-admin.button :href="route('admin.categories.create')">Add category</x-admin.button>
            <x-admin.button :href="route('admin.occasions.create')">Add occasion</x-admin.button>
            <x-admin.button :href="route('admin.collections.create')">Add collection</x-admin.button>
            <x-admin.button variant="ghost" :href="route('admin.inventory.index')">View inventory</x-admin.button>
        </div>
    </x-admin.card>
    <x-admin.card>
        <h2>Recently added products</h2>
        @if ($recentProducts->isEmpty())
            <x-admin.empty>No products yet.</x-admin.empty>
        @else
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
        @endif
    </x-admin.card>
    <x-admin.card>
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
    </x-admin.card>
@endsection
