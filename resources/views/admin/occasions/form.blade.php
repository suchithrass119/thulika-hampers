@extends('admin.layout')

@section('title', $occasion->exists ? 'Edit occasion' : 'Add occasion')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.occasions.index') }}">Occasions</a> /
    <span>{{ $occasion->exists ? 'Edit' : 'Add' }}</span>
@endsection

@section('content')
    <x-admin.titlebar :title="$occasion->exists ? 'Edit occasion' : 'Add occasion'"/>
    <form class="admin-form admin-form--grid" method="post" action="{{ $occasion->exists ? route('admin.occasions.update', $occasion) : route('admin.occasions.store') }}" enctype="multipart/form-data" data-admin-busy>
        @csrf
        @if ($occasion->exists)
            @method('PUT')
        @endif
        <section>
            <h2>Occasion details</h2>
            <x-ui.field id="name" label="Name" value="{{ old('name', $occasion->name) }}" required/>
            <x-ui.field id="slug" label="Slug" value="{{ old('slug', $occasion->slug) }}" required/>
            <x-ui.field id="tagline" label="Tagline" value="{{ old('tagline', $occasion->tagline) }}"/>
            <x-ui.field id="sort_order" label="Display order" type="number" value="{{ old('sort_order', $occasion->sort_order ?? 0) }}"/>
            <div class="field">
                <label class="field__label" for="status">Status</label>
                <select class="control" id="status" name="status">
                    @foreach (['active', 'disabled', 'archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $occasion->status?->value ?? 'active') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </section>
        <section>
            <h2>Image</h2>
            @if ($occasion->exists && $occasion->primaryImage)
                <img src="{{ $occasion->primaryImage->url('thumb') }}" alt="{{ $occasion->primaryImage->alt_text }}" width="120" height="120">
            @endif
            <div class="field">
                <label class="field__label" for="image">Occasion image</label>
                <input class="control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview="occasion-preview">
            </div>
            <div class="admin-preview" id="occasion-preview"></div>
            <x-ui.field id="image_alt" label="Image description" value="{{ old('image_alt', $occasion->image_alt) }}"/>
        </section>
        <section class="admin-form__span">
            <h2>Assigned products</h2>
            <div class="admin-checks">
                @foreach ($products as $product)
                    <label><input type="checkbox" name="products[]" value="{{ $product->id }}" @checked(in_array($product->id, old('products', $selected), true))> {{ $product->name }}</label>
                @endforeach
            </div>
        </section>
        <button class="admin-btn" type="submit">Save occasion</button>
    </form>
@endsection
