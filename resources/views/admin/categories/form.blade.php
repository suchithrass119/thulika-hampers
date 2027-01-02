@extends('admin.layout')

@section('title', $category->exists ? 'Edit category' : 'Add category')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.categories.index') }}">Categories</a> /
    <span>{{ $category->exists ? 'Edit' : 'Add' }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$category->exists ? 'Edit category' : 'Add category'"/>
    <form class="admin-form admin-form--grid" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" data-admin-busy>
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <section>
            <h2>Category details</h2>
            <x-ui.field id="name" label="Name" value="{{ old('name', $category->name) }}" required/>
            <x-ui.field id="slug" label="Slug" value="{{ old('slug', $category->slug) }}" required/>
            <x-ui.field id="description" label="Description" type="textarea">{{ old('description', $category->description) }}</x-ui.field>
            <div class="field">
                <label class="field__label" for="parent_id">Parent category</label>
                <select class="control" id="parent_id" name="parent_id">
                    <option value="">None</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-ui.field id="sort_order" label="Display order" type="number" value="{{ old('sort_order', $category->sort_order ?? 0) }}"/>
            <div class="field">
                <label class="field__label" for="status">Status</label>
                <select class="control" id="status" name="status">
                    @foreach (['active', 'disabled', 'archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $category->status?->value ?? 'active') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </section>
        <section>
            <h2>Image</h2>
            @if ($category->exists && $category->primaryImage)
                <img src="{{ $category->primaryImage->url('thumb') }}" alt="{{ $category->primaryImage->alt_text }}" width="120" height="120">
            @endif
            <div class="field">
                <label class="field__label" for="image">Category image</label>
                <input class="control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview="category-preview">
            </div>
            <div class="admin-preview" id="category-preview"></div>
            <x-ui.field id="image_alt" label="Image description" value="{{ old('image_alt', $category->image_alt) }}"/>
        </section>
        <button class="admin-btn" type="submit">Save category</button>
    </form>
@endsection
