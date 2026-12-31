<button class="{{ $class }} needs-js" type="button" aria-label="Add to bag: {{ $product->name }}" x-data="addToBag" data-slug="{{ $product->slug }}" x-on:click="add">Add to bag</button>
