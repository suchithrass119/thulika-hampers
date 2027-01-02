@extends('admin.layout')

@section('title', 'Inventory')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Inventory</span>
@endsection

@section('content')
    <x-admin.titlebar title="Inventory management"/>
    <x-admin.filters :action="route('admin.inventory.index')" :reset="route('admin.inventory.index')">
        <x-admin.filter id="availability" label="Availability">
            <select id="availability" name="availability">
                <option value="">All</option>
                @foreach ($availabilities as $availability)
                    <option value="{{ $availability->value }}" @selected(($filters['availability'] ?? '') === $availability->value)>{{ $availability->label() }}</option>
                @endforeach
            </select>
        </x-admin.filter>
        <x-admin.filter id="sort" label="Sort">
            <select id="sort" name="sort">
                @foreach (['name' => 'SKU', 'stock_asc' => 'Stock: low to high', 'stock_desc' => 'Stock: high to low', 'newest' => 'Recently updated'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'name') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </x-admin.filter>
        <x-admin.filter id="per_page" label="Records per page">
            <select id="per_page" name="per_page">
                @foreach ([10, 20, 50] as $size)
                    <option value="{{ $size }}" @selected((string) ($filters['per_page'] ?? '10') === (string) $size)>{{ $size }}</option>
                @endforeach
            </select>
        </x-admin.filter>
        <x-admin.filter id="q" label="Search">
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Search...">
        </x-admin.filter>
    </x-admin.filters>
    <x-admin.card>
        @if ($variants->isEmpty())
            <x-admin.empty>No inventory records match these filters.</x-admin.empty>
        @else
            <x-admin.table>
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
            </x-admin.table>
            <x-admin.pagination :paginator="$variants"/>
        @endif
    </x-admin.card>
@endsection
