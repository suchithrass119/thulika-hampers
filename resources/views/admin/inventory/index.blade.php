@extends('admin.layout')

@section('title', 'Inventory')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Inventory</span>
@endsection

@section('content')
    <x-admin.titlebar title="Inventory management"/>
    <form class="admin-card admin-filters" method="get" action="{{ route('admin.inventory.index') }}">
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
            <label for="sort">Sort</label>
            <select id="sort" name="sort">
                @foreach (['name' => 'SKU', 'stock_asc' => 'Stock: low to high', 'stock_desc' => 'Stock: high to low', 'newest' => 'Recently updated'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'name') === $value)>{{ $label }}</option>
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
            <a class="admin-btn admin-btn--ghost" href="{{ route('admin.inventory.index') }}">Reset filters</a>
        </div>
    </form>
    <section class="admin-card">
        @if ($variants->isEmpty())
            <x-admin.empty>No inventory records match these filters.</x-admin.empty>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Product</th><th>SKU</th><th>Stock</th><th>Availability</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach ($variants as $variant)
                            @php($availability = $variant->availability())
                            <tr>
                                <td>{{ $variant->product?->name }}@if ($variant->product?->is_demo) <span class="admin-muted">(sample)</span>@endif</td>
                                <td>{{ $variant->sku }}</td>
                                <td>{{ $variant->stock_on_hand }}</td>
                                <td>
                                    <x-admin.badge :value="$availability->value"/>
                                </td>
                                <td><a href="{{ route('admin.inventory.show', $variant) }}">Adjust / history</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.pagination :paginator="$variants"/>
        @endif
    </section>
@endsection
