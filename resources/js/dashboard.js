import { gsap } from 'gsap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reduceMotion) {
    const items = document.querySelectorAll('[data-suite-enter]');
    if (items.length > 0) {
        gsap.fromTo(
            items,
            { y: 8, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.35, stagger: 0.03, ease: 'power2.out', clearProps: 'transform,opacity' },
        );
    }
}
