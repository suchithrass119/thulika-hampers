import Alpine from '@alpinejs/csp';
import { gsap } from 'gsap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

Alpine.data('inventoryBoard', () => ({
    tab: 'low',

    showLow() {
        this.tab = 'low';
    },

    showIn() {
        this.tab = 'in';
    },

    showOut() {
        this.tab = 'out';
    },

    get lowOpen() {
        return this.tab === 'low';
    },

    get inOpen() {
        return this.tab === 'in';
    },

    get outOpen() {
        return this.tab === 'out';
    },

    get lowSelected() {
        return this.tab === 'low' ? 'true' : 'false';
    },

    get inSelected() {
        return this.tab === 'in' ? 'true' : 'false';
    },

    get outSelected() {
        return this.tab === 'out' ? 'true' : 'false';
    },
}));

Alpine.start();

if (!reduceMotion) {
    const items = document.querySelectorAll('[data-m42-enter]');
    if (items.length > 0) {
        gsap.fromTo(items, { y: 10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45, ease: 'power2.out', clearProps: 'transform,opacity' });
    }
}
