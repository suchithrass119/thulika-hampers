import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const all = (selector) => gsap.utils.toArray(selector);
const isBelowFold = (element) => element.getBoundingClientRect().top > window.innerHeight * 0.85;

/** A photograph uncovers from its lower edge while settling into place. */
function reveal(photo) {
    return gsap
        .timeline()
        .fromTo(photo, { clipPath: 'inset(100% 0% 0% 0%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.3, ease: 'power3.inOut', clearProps: 'clipPath' })
        .fromTo(photo.querySelector('img'), { scale: 1.16 }, { scale: 1, duration: 1.7, ease: 'power3.out', clearProps: 'transform' }, 0.2);
}

/** The ribbon is pulled across, following its own curve. */
function flow(ribbon) {
    return gsap.fromTo(ribbon.querySelector('[data-ribbon-reveal]'), { strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: 2.4, ease: 'power2.inOut', clearProps: 'strokeDashoffset' });
}

function rise(elements) {
    return gsap.fromTo(elements, { y: 26, opacity: 0 }, { y: 0, opacity: 1, duration: 1, ease: 'power3.out', stagger: 0.09, clearProps: 'transform,opacity' });
}

const effects = { reveal, ribbon: flow };

/**
 * Everything is visible by default. Only what is still below the screen is
 * hidden and revealed, so a slow or failed script never leaves a blank page.
 */
export function startMotion() {
    all('[data-ribbon]').forEach((ribbon) => {
        if (isBelowFold(ribbon)) {
            flow(ribbon).pause(0);
            ScrollTrigger.create({ trigger: ribbon, start: 'top 80%', once: true, onEnter: () => flow(ribbon) });
        } else {
            flow(ribbon);
        }
    });

    all('[data-reveal]')
        .filter(isBelowFold)
        .forEach((photo) => {
            gsap.set(photo, { clipPath: 'inset(100% 0% 0% 0%)' });
            ScrollTrigger.create({ trigger: photo, start: 'top 85%', once: true, onEnter: () => reveal(photo) });
        });

    const rising = all('[data-rise]').filter(isBelowFold);

    gsap.set(rising, { y: 26, opacity: 0 });
    ScrollTrigger.batch(rising, { start: 'top 88%', once: true, onEnter: rise });

    // data-replay="id" plays the effect named in data-effect again.
    document.addEventListener('click', ({ target }) => {
        const button = target instanceof Element ? target.closest('[data-replay]') : null;
        const subject = button && document.getElementById(button.dataset.replay);

        if (subject && Object.hasOwn(effects, button.dataset.effect)) {
            effects[button.dataset.effect](subject);
        }
    });

    window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
}

/** The bow loosens, the lid lifts away, then the note and flowers come up. */
export function giftTimeline(box) {
    const part = (name) => box.querySelector(`[data-gift="${name}"]`);

    return gsap
        .timeline({ paused: true, defaults: { ease: 'power3.inOut' } })
        .to(part('bow'), { scaleX: 1.12, scaleY: 0.86, transformOrigin: '50% 100%', duration: 0.35 })
        .to(part('bow'), { scale: 1, duration: 0.3 })
        .to(part('lid'), { y: -118, x: 74, rotation: 17, transformOrigin: '100% 100%', duration: 1.1 }, 0.45)
        .to(part('card'), { y: -74, rotation: -3, transformOrigin: '50% 100%', duration: 1, ease: 'back.out(1.3)' }, 0.85)
        .to(part('flowers'), { y: -30, duration: 1, ease: 'back.out(1.4)' }, 1);
}
