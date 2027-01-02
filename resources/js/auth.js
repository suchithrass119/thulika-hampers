import { gsap } from 'gsap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    button.addEventListener('click', () => {
        const field = document.getElementById(button.getAttribute('aria-controls') || '');
        if (!(field instanceof HTMLInputElement)) {
            return;
        }

        const hidden = field.type === 'password';
        field.type = hidden ? 'text' : 'password';
        button.setAttribute('aria-pressed', hidden ? 'true' : 'false');
        button.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
    });
});

if (!reduceMotion) {
    const items = document.querySelectorAll('[data-auth-enter]');
    if (items.length > 0) {
        gsap.fromTo(items, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, stagger: 0.08, ease: 'power2.out', clearProps: 'transform,opacity' });
    }
}
