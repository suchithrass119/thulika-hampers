@extends('admin.layout')

@section('title', 'Collections')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Collections</span>
@endsection

@section('content')
    <x-admin.titlebar title="Collection management"/>
    <form class="admin-card admin-filters" method="get" action="{{ route('admin.collections.index') }}">
        <div class="admin-filter">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">All</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(($filters['type'] ?? '') === $type->value)>{{ ucfirst($type->value) }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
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
            <a class="admin-btn admin-btn--ghost" href="{{ route('admin.collections.index') }}">Reset filters</a>
        </div>
    </form>
    <p><a class="admin-btn" href="{{ route('admin.collections.create') }}">+ Add Collection</a></p>
    <section class="admin-card">
        @if ($collections->isEmpty())
            <x-admin.empty>No collections match these filters.</x-admin.empty>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>No.</th><th>Collection</th><th>Type</th><th>Products</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach ($collections as $index => $collection)
                            <tr>
                                <td>{{ $collections->firstItem() + $index }}</td>
                                <td>{{ $collection->name }}@if ($collection->is_demo) <span class="admin-muted">(sample curated)</span>@endif</td>
                                <td>{{ ucfirst($collection->type->value) }}</td>
                                <td>{{ $collection->products_count }}</td>
                                <td><x-admin.badge :value="$collection->status->value"/></td>
                                <td>
                                    <a href="{{ route('admin.collections.show', $collection) }}">View</a>
                                    <a href="{{ route('admin.collections.edit', $collection) }}">Edit</a>
                                    @if ($collection->status->value === 'archived')
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="restore-collection-{{ $collection->id }}">Restore</button>
                                    @else
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="archive-collection-{{ $collection->id }}">Archive</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.pagination :paginator="$collections"/>
        @endif
    </section>
    @foreach ($collections as $collection)
        @if ($collection->status->value === 'archived')
            <x-admin.confirm id="restore-collection-{{ $collection->id }}" title="Restore this collection as inactive?" :action="route('admin.collections.restore', $collection)" submit="Restore"/>
        @else
            <x-admin.confirm id="archive-collection-{{ $collection->id }}" title="Archive this collection?" :action="route('admin.collections.archive', $collection)" submit="Archive">
                <p>Archived collections leave the homepage and shop filters.</p>
            </x-admin.confirm>
        @endif
    @endforeach
@endsection
