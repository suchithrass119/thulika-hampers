@extends('admin.layout')

@section('title', 'Collections')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Collections</span>
@endsection

@section('content')
    <x-admin.titlebar title="Collection management"/>
    <x-admin.filters :action="route('admin.collections.index')" :reset="route('admin.collections.index')">
        <x-admin.filter id="type" label="Type">
            <select id="type" name="type">
                <option value="">All</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(($filters['type'] ?? '') === $type->value)>{{ ucfirst($type->value) }}</option>
                @endforeach
            </select>
        </x-admin.filter>
        <x-admin.filter id="status" label="Status">
            <select id="status" name="status">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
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
    <p><x-admin.button :href="route('admin.collections.create')">+ Add Collection</x-admin.button></p>
    <x-admin.card>
        @if ($collections->isEmpty())
            <x-admin.empty>No collections match these filters.</x-admin.empty>
        @else
            <x-admin.table>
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
                                    <x-admin.button variant="ghost" type="button" data-confirm="restore-collection-{{ $collection->id }}">Restore</x-admin.button>
                                @else
                                    <x-admin.button variant="ghost" type="button" data-confirm="archive-collection-{{ $collection->id }}">Archive</x-admin.button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
            <x-admin.pagination :paginator="$collections"/>
        @endif
    </x-admin.card>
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
