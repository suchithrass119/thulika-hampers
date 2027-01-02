@php($idPrefix = $idPrefix ?? '')
<form class="shop-filter-form" method="get" action="{{ route('shop.index') }}">
    @if (($filters['collection'] ?? '') !== '')
        <input type="hidden" name="collection" value="{{ $filters['collection'] }}">
    @endif
    <x-ui.field :id="$idPrefix.'q'" name="q" label="Search" type="search" value="{{ $filters['q'] }}" maxlength="80"/>
    <div class="field">
        <label class="field__label" for="{{ $idPrefix }}category">Category</label>
        <div class="select">
            <select class="control" id="{{ $idPrefix }}category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-ui.icon name="chevron-down"/>
        </div>
    </div>
    <div class="field">
        <label class="field__label" for="{{ $idPrefix }}occasion">Occasion</label>
        <div class="select">
            <select class="control" id="{{ $idPrefix }}occasion" name="occasion">
                <option value="">All occasions</option>
                @foreach ($occasions as $occasion)
                    <option value="{{ $occasion->slug }}" @selected($filters['occasion'] === $occasion->slug)>{{ $occasion->name }}</option>
                @endforeach
            </select>
            <x-ui.icon name="chevron-down"/>
        </div>
    </div>
    <div class="field">
        <label class="field__label" for="{{ $idPrefix }}availability">Availability</label>
        <div class="select">
            <select class="control" id="{{ $idPrefix }}availability" name="availability">
                <option value="">Any availability</option>
                @foreach ($availabilities as $availability)
                    <option value="{{ $availability->value }}" @selected($filters['availability'] === $availability->value)>{{ $availability->label() }}</option>
                @endforeach
            </select>
            <x-ui.icon name="chevron-down"/>
        </div>
    </div>
    <x-ui.field :id="$idPrefix.'min'" name="min" label="Minimum price (₹)" value="{{ request('min') }}" inputmode="decimal"/>
    <x-ui.field :id="$idPrefix.'max'" name="max" label="Maximum price (₹)" value="{{ request('max') }}" inputmode="decimal"/>
    <div class="field">
        <label class="field__label" for="{{ $idPrefix }}sort">Sort</label>
        <div class="select">
            <select class="control" id="{{ $idPrefix }}sort" name="sort">
                <option value="newest" @selected($filters['sort'] === 'newest')>Newest</option>
                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: high to low</option>
                <option value="name" @selected($filters['sort'] === 'name')>Name</option>
            </select>
            <x-ui.icon name="chevron-down"/>
        </div>
    </div>
    <x-ui.button type="submit">Apply filters</x-ui.button>
</form>
