@extends('admin.layout')

@section('title', 'Products')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Products</span>
@endsection

@section('content')
    <x-admin.titlebar title="Product management"/>
    <form class="admin-card admin-filters" method="get" action="{{ route('admin.products.index') }}">
        <div class="admin-filter">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="occasion">Occasion</label>
            <select id="occasion" name="occasion">
                <option value="">All</option>
                @foreach ($occasions as $occasion)
                    <option value="{{ $occasion->slug }}" @selected(($filters['occasion'] ?? '') === $occasion->slug)>{{ $occasion->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="collection">Collection</label>
            <select id="collection" name="collection">
                <option value="">All</option>
                @foreach ($collections as $collection)
                    <option value="{{ $collection->slug }}" @selected(($filters['collection'] ?? '') === $collection->slug)>{{ $collection->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="availability">Availability</label>
            <select id="availability" name="availability">
                <option value="">All</option>
                @foreach ($availabilities as $availability)
                    <option value="{{ $availability->value }}" @selected(($filters['availability'] ?? '') === $availability->value)>{{ $availability->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ ucfirst($status->value) }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="sort">Sort</label>
            <select id="sort" name="sort">
                @foreach (['order' => 'Display order', 'name' => 'Name', 'newest' => 'Newest', 'oldest' => 'Oldest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'stock_asc' => 'Stock: low to high', 'stock_desc' => 'Stock: high to low'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'order') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="per_page">Records per page</label>
            <select id="per_page" name="per_page">
                @foreach ([10, 20, 50] as $size)
                    <option value="{{ $size }}" @selected((string) ($filters['per_page'] ?? '10') === (string) $size)>{{ $size }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="q">Search</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Search...">
        </div>
        <div class="admin-actions">
            <button class="admin-btn" type="submit">Apply filters</button>
            <a class="admin-btn admin-btn--ghost" href="{{ route('admin.products.index') }}">Reset filters</a>
        </div>
    </form>
    <div class="admin-toolbar">
        <a class="admin-btn" href="{{ route('admin.products.create') }}">+ Add Product</a>
    </div>
    <section class="admin-card">
        @if ($products->isEmpty())
            <x-admin.empty>No products match these filters.</x-admin.empty>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $index => $product)
                            @php
                                $variant = $product->defaultVariant;
                                $availability = $variant?->availability();
                            @endphp
                            <tr>
                                <td>{{ $products->firstItem() + $index }}</td>
                                <td>
                                    {{ $product->name }}
                                    @if ($product->is_demo)<span class="admin-muted">(sample)</span>@endif
                                    <div class="admin-muted">{{ $variant?->sku }}</div>
                                </td>
                                <td>{{ $variant ? \App\Support\Money::format($variant->price_paise) : '—' }}</td>
                                <td>{{ $variant?->stock_on_hand }}</td>
                                <td>
                                    @if ($availability === \App\Modules\Catalog\Enums\Availability::SoldOut && $product->status->value === 'active')
                                        <x-admin.badge value="sold_out"/>
                                    @else
                                        <x-admin.badge :value="$product->status->value"/>
                                    @endif
                                </td>
                                <td class="admin-actions">
                                    <a href="{{ route('admin.products.show', $product) }}">View</a>
                                    <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                    @if ($product->status->value === 'archived')
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="restore-product-{{ $product->id }}">Restore</button>
                                    @else
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="archive-product-{{ $product->id }}">Archive</button>
                                    @endif
                                </td>
                            </tr>
                            @if ($product->status->value === 'archived')
                                <x-admin.confirm id="restore-product-{{ $product->id }}" title="Restore this product as a draft?" :action="route('admin.products.restore', $product)" submit="Restore"/>
                            @else
                                <x-admin.confirm id="archive-product-{{ $product->id }}" title="Archive this product?" :action="route('admin.products.archive', $product)" submit="Archive">
                                    <p>Archived products leave the public shop.</p>
                                </x-admin.confirm>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.pagination :paginator="$products"/>
        @endif
    </section>
@endsection
