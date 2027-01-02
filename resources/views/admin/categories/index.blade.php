@extends('admin.layout')

@section('title', 'Categories')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Categories</span>
@endsection

@section('content')
    <x-admin.titlebar title="Category management"/>
    <x-admin.filters :action="route('admin.categories.index')" :reset="route('admin.categories.index')">
        <x-admin.filter id="parent" label="Parent">
            <select id="parent" name="parent">
                <option value="">All</option>
                <option value="root" @selected(($filters['parent'] ?? '') === 'root')>Top level</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->slug }}" @selected(($filters['parent'] ?? '') === $parent->slug)>{{ $parent->name }}</option>
                @endforeach
            </select>
        </x-admin.filter>
        <x-admin.filter id="status" label="Status">
            <select id="status" name="status">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ ucfirst($status->value) }}</option>
                @endforeach
            </select>
        </x-admin.filter>
        <x-admin.filter id="sort" label="Sort">
            <select id="sort" name="sort">
                @foreach (['order' => 'Display order', 'name' => 'Name', 'newest' => 'Newest', 'status' => 'Status'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'order') === $value)>{{ $label }}</option>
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
    <p><x-admin.button :href="route('admin.categories.create')">+ Add Category</x-admin.button></p>
    <x-admin.card>
        @if ($categories->isEmpty())
            <x-admin.empty>No categories match these filters.</x-admin.empty>
        @else
            <x-admin.table>
                <thead><tr><th>No.</th><th>Category</th><th>Parent</th><th>Products</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach ($categories as $index => $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $index }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->parent?->name ?? '—' }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td><x-admin.badge :value="$category->status->value"/></td>
                            <td>
                                <a href="{{ route('admin.categories.show', $category) }}">View</a>
                                <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                @if ($category->status->value === 'archived')
                                    <x-admin.button variant="ghost" type="button" data-confirm="restore-category-{{ $category->id }}">Restore</x-admin.button>
                                @else
                                    <x-admin.button variant="ghost" type="button" data-confirm="archive-category-{{ $category->id }}">Archive</x-admin.button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
            <x-admin.pagination :paginator="$categories"/>
        @endif
    </x-admin.card>
    @foreach ($categories as $category)
        @if ($category->status->value === 'archived')
            <x-admin.confirm id="restore-category-{{ $category->id }}" title="Restore this category as inactive?" :action="route('admin.categories.restore', $category)" submit="Restore"/>
        @else
            <x-admin.confirm id="archive-category-{{ $category->id }}" title="Archive this category?" :action="route('admin.categories.archive', $category)" submit="Archive">
                <p>A category with products or subcategories cannot be archived.</p>
            </x-admin.confirm>
        @endif
    @endforeach
@endsection
