/*
 * Behaviour for the homepage previews. Each concept styles the same small
 * behaviours in its own way through data attributes and CSS.
 */
import Alpine from '@alpinejs/csp';
import { addToBag, bag, wishlist, wishlistButton } from '../shop';
import { giftBox, searchBar, toasts } from '../components';
import '../dialogs';

Alpine.store('toasts', toasts());
Alpine.store('bag', bag());
Alpine.store('wishlist', wishlist());
Alpine.data('addToBag', addToBag);
Alpine.data('wishlistButton', wishlistButton);
Alpine.data('giftBox', giftBox);
Alpine.data('searchBar', searchBar);

/** One active item out of several: testimonials, occasion index, hamper steps. */
Alpine.data('cycle', () => ({
    index: 0,
    size: 1,

    init() {
        this.size = Number(this.$root.dataset.size) || 1;
        this.$root.setAttribute('data-ready', '');
    },

    next() {
        this.index = (this.index + 1) % this.size;
    },

    previous() {
        this.index = (this.index + this.size - 1) % this.size;
    },

    get current() {
        return String(this.index);
    },

    is(index) {
        return this.index === index;
    },

    show(index) {
        this.index = index;
    },

    get position() {
        return `${this.index + 1} / ${this.size}`;
    },
}));

/** A name typed into the personalisation preview. */
Alpine.data('monogram', () => ({
    name: '',

    get shown() {
        return this.name.trim() || this.$root.dataset.fallback;
    },

    get initial() {
        return Array.from(this.shown)[0].toUpperCase();
    },
}));

/** Choices in the hamper preview. */
Alpine.data('picker', () => ({
    chosen: [],

    init() {
        this.chosen = (this.$root.dataset.start || '').split(',').filter(Boolean);
    },

    get choice() {
        return this.chosen[0] ?? '';
    },

    has(item) {
        return this.chosen.includes(item);
    },

    toggle(item) {
        if (this.has(item)) {
            this.chosen = this.chosen.filter((other) => other !== item);
        } else if (this.chosen.length < 4) {
            this.chosen = [...this.chosen, item];
        }
    },

    only(item) {
        this.chosen = [item];
    },

    get summary() {
        return `${this.chosen.length} of 4 chosen`;
    },
}));

/** Links to pages that do not exist yet say so. */
Alpine.data('soon', () => ({
    tell() {
        Alpine.store('toasts').show('This is a design preview. That page is not built yet.');
    },
}));

Alpine.start();

const moving = window.matchMedia('(prefers-reduced-motion: no-preference)').matches;

// Entrance on scroll. Elements already on screen are never hidden.
if (moving && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.setAttribute('data-enter', 'in');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px' },
    );

    document.querySelectorAll('[data-enter]').forEach((element) => {
        if (element.getBoundingClientRect().top > window.innerHeight) {
            element.setAttribute('data-enter', 'wait');
            observer.observe(element);
        }
    });

    // Keyboard users never land on something still hidden.
    document.addEventListener('focusin', ({ target }) => target.closest?.('[data-enter="wait"]')?.setAttribute('data-enter', 'in'));
}

// Headers that change once the page has scrolled.
const header = document.querySelector('[data-sticky]');

if (header) {
    const update = () => header.toggleAttribute('data-scrolled', window.scrollY > 60);

    window.addEventListener('scroll', update, { passive: true });
    update();
}

// Buttons that move a horizontal row.
document.addEventListener('click', ({ target }) => {
    const button = target instanceof Element ? target.closest('[data-scroll]') : null;
    const row = button && document.getElementById(button.dataset.scroll);

    row?.scrollBy({ left: row.clientWidth * 0.8 * Number(button.dataset.step), behavior: moving ? 'smooth' : 'auto' });
});
