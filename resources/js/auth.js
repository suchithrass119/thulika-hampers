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

document.querySelectorAll('[data-auth-form]').forEach((form) => {
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    form.addEventListener('submit', (event) => {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.submitting = 'true';
        const button = form.querySelector('[data-auth-submit]');
        const label = form.querySelector('[data-auth-submit-label]');
        if (button instanceof HTMLButtonElement) {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        }
        if (label instanceof HTMLElement) {
            label.textContent = 'Please wait…';
        }
    });
});

if (!reduceMotion) {
    const photo = document.querySelector('.auth-split__photo');
    const brand = document.querySelector('[data-auth-brand]');
    const logo = document.querySelector('[data-auth-logo]');
    const panel = document.querySelectorAll('[data-auth-enter], .auth-split__panel h1, .auth-ornament, .auth-kicker, .auth-lede, .auth-secure');

    if (photo) {
        gsap.fromTo(photo, { scale: 1.04, opacity: 0.72 }, { scale: 1, opacity: 1, duration: 0.9, ease: 'power2.out', clearProps: 'transform,opacity' });
    }
    if (brand) {
        gsap.fromTo(brand, { y: 12, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, ease: 'power2.out', clearProps: 'transform,opacity' });
    }
    if (logo) {
        gsap.fromTo(logo, { opacity: 0 }, { opacity: 1, duration: 0.55, ease: 'power1.out', clearProps: 'opacity' });
    }
    if (panel.length > 0) {
        gsap.fromTo(panel, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.55, stagger: 0.05, ease: 'power2.out', clearProps: 'transform,opacity' });
    }
}
