@extends('admin.layout')

@section('title', 'Categories')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Categories</span>
@endsection

@section('content')
    <x-admin.titlebar title="Category management"/>
    <form class="admin-card admin-filters" method="get" action="{{ route('admin.categories.index') }}">
        <div class="admin-filter">
            <label for="parent">Parent</label>
            <select id="parent" name="parent">
                <option value="">All</option>
                <option value="root" @selected(($filters['parent'] ?? '') === 'root')>Top level</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->slug }}" @selected(($filters['parent'] ?? '') === $parent->slug)>{{ $parent->name }}</option>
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
                @foreach (['order' => 'Display order', 'name' => 'Name', 'newest' => 'Newest', 'status' => 'Status'] as $value => $label)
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
            <a class="admin-btn admin-btn--ghost" href="{{ route('admin.categories.index') }}">Reset filters</a>
        </div>
    </form>
    <p><a class="admin-btn" href="{{ route('admin.categories.create') }}">+ Add Category</a></p>
    <section class="admin-card">
        @if ($categories->isEmpty())
            <x-admin.empty>No categories match these filters.</x-admin.empty>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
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
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="restore-category-{{ $category->id }}">Restore</button>
                                    @else
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="archive-category-{{ $category->id }}">Archive</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.pagination :paginator="$categories"/>
        @endif
    </section>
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
