import Alpine from '@alpinejs/csp';

const TOAST_TIME = 6000;

export function toasts() {
    let nextId = 1;

    return {
        items: [],

        show(text, tone = 'plain') {
            const id = nextId++;

            this.items = [...this.items.slice(-2), { id, text, className: tone === 'error' ? 'toast--error' : '' }];

            // Errors stay until dismissed.
            if (tone !== 'error') {
                setTimeout(() => this.dismiss(id), TOAST_TIME);
            }
        },

        dismiss(id) {
            this.items = this.items.filter((item) => item.id !== id);
        },
    };
}

/** A button that shows the toast described by its data attributes. */
export function toaster() {
    return {
        show() {
            Alpine.store('toasts').show(this.$root.dataset.text, this.$root.dataset.tone);
        },
    };
}

export function quantity() {
    return {
        value: 1,
        min: 1,
        max: 10,

        init() {
            const { value, min, max } = this.$root.dataset;

            this.min = Number(min);
            this.max = Number(max);
            this.value = Number(value);
        },

        decrease() {
            this.value = Math.max(this.min, this.value - 1);
        },

        increase() {
            this.value = Math.min(this.max, this.value + 1);
        },

        get atMin() {
            return this.value <= this.min;
        },

        get atMax() {
            return this.value >= this.max;
        },
    };
}

export function searchBar() {
    return {
        query: '',

        get hasQuery() {
            return this.query !== '';
        },

        clear() {
            this.query = '';
            this.$refs.input.focus();
        },
    };
}

/** Links to pages that do not exist yet say so. */
export function soon() {
    return {
        tell() {
            Alpine.store('toasts').show('This is a design preview. That page is not built yet.');
        },
    };
}

/** A name typed into the personalisation preview. */
export function monogram() {
    return {
        name: '',

        get shown() {
            return this.name.trim() || this.$root.dataset.fallback;
        },
    };
}

/** Shows how a button looks while something is being saved. */
export function submitDemo() {
    return {
        busy: false,

        run() {
            if (this.busy) {
                return;
            }

            this.busy = true;
            setTimeout(() => {
                this.busy = false;
                Alpine.store('toasts').show('Your note has been saved');
            }, 1600);
        },

        get label() {
            return this.busy ? 'Saving your note' : 'Save the note';
        },
    };
}

export function giftBox() {
    let timeline = null;

    return {
        opened: false,

        get label() {
            return this.opened ? 'Wrap it again' : 'Open the gift';
        },

        async toggle() {
            this.opened = !this.opened;

            const { giftTimeline } = await import('./motion');

            timeline ??= giftTimeline(this.$refs.box);

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                timeline.progress(this.opened ? 1 : 0).pause();
            } else if (this.opened) {
                timeline.timeScale(1).play();
            } else {
                timeline.timeScale(1.6).reverse();
            }
        },
    };
}
