@props(['collection', 'reverse' => false])

@if ($reverse)
    <section class="c-band" id="{{ $collection->slug }}">
        <div class="c-section wrap c-split home-collection home-collection--reverse">
            <x-ui.picture :name="$collection->image" :alt="$collection->imageAlt" sizes="(min-width: 56rem) 45vw, 90vw" data-reveal/>
            <div class="c-copy">
                <x-storefront.section-heading :title="$collection->name" :text="$collection->line.'. Sample products and prices.'"/>
                <x-ui.button href="#gifts" variant="secondary">View sample gifts</x-ui.button>
            </div>
        </div>
    </section>
@else
    <section class="c-section wrap c-split home-collection" id="{{ $collection->slug }}">
        <x-ui.picture :name="$collection->image" :alt="$collection->imageAlt" sizes="(min-width: 56rem) 45vw, 90vw" data-reveal/>
        <div class="c-copy">
            <x-storefront.section-heading :title="$collection->name" :text="$collection->line.'. Sample products and prices.'"/>
            <x-ui.button href="#gifts" variant="secondary">View sample gifts</x-ui.button>
        </div>
    </section>
@endif
