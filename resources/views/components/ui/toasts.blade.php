<div class="toasts" role="status" aria-live="polite" x-data>
    <template x-for="toast in $store.toasts.items" x-bind:key="toast.id">
        <div class="toast" x-bind:class="toast.className">
            <span class="grow py-2" x-text="toast.text"></span>
            <button class="icon-btn" type="button" aria-label="Dismiss" x-on:click="$store.toasts.dismiss(toast.id)"><x-ui.icon name="x" size="18"/></button>
        </div>
    </template>
</div>
