@extends('admin.layout')

@section('title', $collection->exists ? 'Edit collection' : 'Add collection')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.collections.index') }}">Collections</a> /
    <span>{{ $collection->exists ? 'Edit' : 'Add' }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$collection->exists ? 'Edit collection' : 'Add collection'"/>
    <p class="admin-muted">Collections are curated edits. They are not sales rankings or bestseller statistics.</p>
    <form class="admin-form admin-form--grid" method="post" action="{{ $collection->exists ? route('admin.collections.update', $collection) : route('admin.collections.store') }}" enctype="multipart/form-data" data-admin-busy>
        @csrf
        @if ($collection->exists)
            @method('PUT')
        @endif
        <section>
            <h2>Collection details</h2>
            <x-ui.field id="name" label="Name" value="{{ old('name', $collection->name) }}" required/>
            <x-ui.field id="slug" label="Slug" value="{{ old('slug', $collection->slug) }}" required/>
            <x-ui.field id="tagline" label="Tagline" value="{{ old('tagline', $collection->tagline) }}"/>
            <div class="field">
                <label class="field__label" for="type">Type</label>
                <select class="control" id="type" name="type">
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $collection->type?->value ?? 'curated') === $type->value)>{{ ucfirst($type->value) }}</option>
                    @endforeach
                </select>
            </div>
            <x-ui.field id="sort_order" label="Display order" type="number" value="{{ old('sort_order', $collection->sort_order ?? 0) }}"/>
            <div class="field">
                <label class="field__label" for="status">Status</label>
                <select class="control" id="status" name="status">
                    @foreach (['active', 'disabled', 'archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $collection->status?->value ?? 'active') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <label><input type="checkbox" name="is_demo" value="1" @checked(old('is_demo', $collection->is_demo))> Demonstration collection</label>
        </section>
        <section>
            <h2>Image</h2>
            @if ($collection->exists && $collection->primaryImage)
                <img src="{{ $collection->primaryImage->url('thumb') }}" alt="{{ $collection->primaryImage->alt_text }}" width="120" height="120">
            @endif
            <div class="field">
                <label class="field__label" for="image">Collection image</label>
                <input class="control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview="collection-preview">
            </div>
            <div class="admin-preview" id="collection-preview"></div>
            <x-ui.field id="image_alt" label="Image description" value="{{ old('image_alt', $collection->image_alt) }}"/>
        </section>
        <section class="admin-form__span">
            <h2>Assigned products</h2>
            <div class="admin-checks">
                @foreach ($products as $product)
                    <label><input type="checkbox" name="products[]" value="{{ $product->id }}" @checked(in_array($product->id, old('products', $selected), true))> {{ $product->name }}</label>
                @endforeach
            </div>
        </section>
        <button class="admin-btn" type="submit">Save collection</button>
    </form>
@endsection
