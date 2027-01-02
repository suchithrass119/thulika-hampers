import Alpine from '@alpinejs/csp';
import { addToBag, bag, wishlist, wishlistButton } from './shop';
import { giftBox, monogram, quantity, searchBar, soon, submitDemo, toaster, toasts } from './components';
import './dialogs';

Alpine.store('toasts', toasts());
Alpine.store('bag', bag());
Alpine.store('wishlist', wishlist());
Alpine.data('addToBag', addToBag);
Alpine.data('giftBox', giftBox);
Alpine.data('quantity', quantity);
Alpine.data('searchBar', searchBar);
Alpine.data('submitDemo', submitDemo);
Alpine.data('toaster', toaster);
Alpine.data('monogram', monogram);
Alpine.data('soon', soon);
Alpine.data('wishlistButton', wishlistButton);
Alpine.start();

// Animation is an extra. It loads after the page works, only where a page uses
// it, and only for people who have not asked for less motion.
if (document.querySelector('[data-reveal], [data-rise], [data-ribbon]') && window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    import('./motion').then(({ startMotion }) => startMotion());
}
