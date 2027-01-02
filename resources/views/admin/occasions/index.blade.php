@extends('admin.layout')

@section('title', 'Occasions')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> / <span>Occasions</span>
@endsection

@section('content')
    <x-admin.titlebar title="Occasion management"/>
    <form class="admin-card admin-filters" method="get" action="{{ route('admin.occasions.index') }}">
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
            <a class="admin-btn admin-btn--ghost" href="{{ route('admin.occasions.index') }}">Reset filters</a>
        </div>
    </form>
    <p><a class="admin-btn" href="{{ route('admin.occasions.create') }}">+ Add Occasion</a></p>
    <section class="admin-card">
        @if ($occasions->isEmpty())
            <x-admin.empty>No occasions match these filters.</x-admin.empty>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>No.</th><th>Occasion</th><th>Products</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach ($occasions as $index => $occasion)
                            <tr>
                                <td>{{ $occasions->firstItem() + $index }}</td>
                                <td>{{ $occasion->name }}</td>
                                <td>{{ $occasion->products_count }}</td>
                                <td><x-admin.badge :value="$occasion->status->value"/></td>
                                <td>
                                    <a href="{{ route('admin.occasions.show', $occasion) }}">View</a>
                                    <a href="{{ route('admin.occasions.edit', $occasion) }}">Edit</a>
                                    @if ($occasion->status->value === 'archived')
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="restore-occasion-{{ $occasion->id }}">Restore</button>
                                    @else
                                        <button class="admin-btn admin-btn--ghost" type="button" data-confirm="archive-occasion-{{ $occasion->id }}">Archive</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.pagination :paginator="$occasions"/>
        @endif
    </section>
    @foreach ($occasions as $occasion)
        @if ($occasion->status->value === 'archived')
            <x-admin.confirm id="restore-occasion-{{ $occasion->id }}" title="Restore this occasion as inactive?" :action="route('admin.occasions.restore', $occasion)" submit="Restore"/>
        @else
            <x-admin.confirm id="archive-occasion-{{ $occasion->id }}" title="Archive this occasion?" :action="route('admin.occasions.archive', $occasion)" submit="Archive">
                <p>Archived occasions leave public navigation.</p>
            </x-admin.confirm>
        @endif
    @endforeach
@endsection
