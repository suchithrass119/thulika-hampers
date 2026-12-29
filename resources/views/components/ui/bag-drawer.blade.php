{{-- A preview only: the server will calculate every price and total (M008). --}}
<dialog class="drawer" id="bag" aria-labelledby="bag-title" x-data>
    <div class="drawer__head">
        <h2 class="text-heading" id="bag-title">Your bag</h2>
        <button class="icon-btn -mr-2.5" type="button" data-close aria-label="Close bag"><x-ui.icon name="x"/></button>
    </div>
    <div class="drawer__body">
        <p class="sr-only" role="status" x-text="$store.bag.message"></p>
        <div x-show="$store.bag.isEmpty">
            <x-ui.empty-state title="Nothing here yet" text="Choose a gift and it will wait for you here.">
                <x-ui.button variant="secondary" data-close>Keep looking</x-ui.button>
            </x-ui.empty-state>
        </div>
        <ul>
            <template x-for="line in $store.bag.lines" x-bind:key="line.slug">
                <li class="bag-line">
                    <img x-bind:src="line.image" alt="" width="80" height="96">
                    <div class="grid content-between gap-2">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-product" x-text="line.name"></p>
                            <button class="icon-btn -mt-2 -mr-2.5" type="button" x-bind:aria-label="line.removeLabel" x-on:click="$store.bag.remove(line.slug)"><x-ui.icon name="trash-2" size="18"/></button>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="quantity" role="group" x-bind:aria-label="line.quantityLabel">
                                <button class="icon-btn" type="button" aria-label="One less" x-bind:disabled="line.atMin" x-on:click="$store.bag.change(line.slug, -1)"><x-ui.icon name="minus" size="18"/></button>
                                <span class="quantity__value" x-text="line.quantity"></span>
                                <button class="icon-btn" type="button" aria-label="One more" x-bind:disabled="line.atMax" x-on:click="$store.bag.change(line.slug, 1)"><x-ui.icon name="plus" size="18"/></button>
                            </div>
                            <span class="price" x-text="line.total"></span>
                        </div>
                    </div>
                </li>
            </template>
        </ul>
    </div>
    <div class="drawer__foot" x-show="$store.bag.hasLines">
        <p class="flex items-baseline justify-between"><span>Subtotal</span><span class="price text-lede" x-text="$store.bag.total"></span></p>
        <p class="text-label text-muted">Delivery and any discount are worked out at checkout.</p>
        <x-ui.button class="btn--wide" icon="arrow-right">Go to checkout</x-ui.button>
    </div>
</dialog>
