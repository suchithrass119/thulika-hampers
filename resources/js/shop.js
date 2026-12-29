/*
 * Bag and wishlist preview, kept in memory only until M008.
 * Prices here are for display. The server will always calculate the real total.
 */
import Alpine from '@alpinejs/csp';
import { openDialog } from './dialogs';

const MAX_QUANTITY = 10;

const products = new Map(JSON.parse(document.body.dataset.catalog || '[]').map((product) => [product.slug, product]));
const rupees = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });

function toLine(slug, quantity) {
    const product = products.get(slug);
    const safe = Math.min(Math.max(quantity, 1), MAX_QUANTITY);

    return {
        ...product,
        quantity: safe,
        total: rupees.format((product.price * safe) / 100),
        atMin: safe === 1,
        atMax: safe === MAX_QUANTITY,
        removeLabel: `Remove ${product.name}`,
        quantityLabel: `Quantity of ${product.name}`,
    };
}

export function bag() {
    return {
        lines: [],
        message: '',

        add(slug) {
            const product = products.get(slug);

            if (!product?.available) {
                return;
            }

            if (this.lines.some((line) => line.slug === slug)) {
                this.change(slug, 1);
            } else {
                this.lines = [...this.lines, toLine(slug, 1)];
            }

            this.message = `${product.name} added to your bag`;
            openDialog('bag');
        },

        change(slug, step) {
            this.lines = this.lines.map((line) => (line.slug === slug ? toLine(slug, line.quantity + step) : line));
            this.message = `Subtotal ${this.total}`;
        },

        remove(slug) {
            this.lines = this.lines.filter((line) => line.slug !== slug);
            this.message = `${products.get(slug).name} removed`;
            // The button that had focus is gone, so focus moves to a safe place.
            document.querySelector('#bag [data-close]')?.focus();
        },

        get count() {
            return this.lines.reduce((sum, line) => sum + line.quantity, 0);
        },

        get hasLines() {
            return this.lines.length > 0;
        },

        get isEmpty() {
            return this.lines.length === 0;
        },

        get label() {
            return this.count === 0 ? 'Open bag, empty' : `Open bag, ${this.count} ${this.count === 1 ? 'gift' : 'gifts'}`;
        },

        get total() {
            return rupees.format(this.lines.reduce((sum, line) => sum + line.price * line.quantity, 0) / 100);
        },
    };
}

export function wishlist() {
    return {
        slugs: [],

        has(slug) {
            return this.slugs.includes(slug);
        },

        toggle(slug) {
            this.slugs = this.has(slug) ? this.slugs.filter((other) => other !== slug) : [...this.slugs, slug];
        },
    };
}

export function addToBag() {
    return {
        add() {
            Alpine.store('bag').add(this.$root.dataset.slug);
        },
    };
}

export function wishlistButton() {
    return {
        get pressed() {
            return String(Alpine.store('wishlist').has(this.$root.dataset.slug));
        },

        toggle() {
            const { slug, name } = this.$root.dataset;

            Alpine.store('wishlist').toggle(slug);
            Alpine.store('toasts').show(`${name} ${this.pressed === 'true' ? 'saved to' : 'removed from'} your wishlist`);
        },
    };
}
