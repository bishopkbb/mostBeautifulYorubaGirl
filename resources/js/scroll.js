import { gsap } from 'gsap';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

/**
 * What each data-scroll value does when its element is first mostly in view.
 * rise: lifts into place. rule: draws across. glide and glide-right: slide in from the left or right edge by their own width,
 * as the text blocks do on the reference page. zoom: an image that settles from a slight enlargement. focus: words that come out of a blur, as the hero words do.
 */
const effects = {
    rise: { from: { opacity: 0, y: 36 }, to: { opacity: 1, y: 0 }, duration: 0.9, ease: 'power3.out' },
    rule: { from: { opacity: 1, scaleX: 0, transformOrigin: 'left center' }, to: { scaleX: 1 }, duration: 1.2, ease: 'power3.out' },
    glide: { from: { opacity: 1, xPercent: -100 }, to: { xPercent: 0 }, duration: 1.2, ease: 'power3.inOut' },
    'glide-right': { from: { opacity: 1, xPercent: 100 }, to: { xPercent: 0 }, duration: 1.2, ease: 'power3.inOut' },
    focus: { from: { opacity: 0, y: 24, filter: 'blur(14px)' }, to: { opacity: 1, y: 0, filter: 'blur(0px)', clearProps: 'filter' }, duration: 1.3, ease: 'power3.out' },
    zoom: { from: { opacity: 1, scale: 1.2 }, to: { scale: 1 }, duration: 1.8, ease: 'power2.out' },
};

/**
 * Anything marked data-scroll plays once, the first time it is mostly in view. data-delay (seconds) staggers neighbours.
 * Without motion, or without the observer, everything simply shows.
 */
export default () => {
    const items = [...document.querySelectorAll('[data-scroll]')];
    const show = (item) => {
        item.style.animation = 'none';
        item.style.opacity = '1';
    };

    if (reduced.matches || !('IntersectionObserver' in window)) {
        items.forEach(show);

        return;
    }

    const seen = new IntersectionObserver(
        (entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
                const { from, to, duration, ease } = effects[target.dataset.scroll] ?? effects.rise;

                seen.unobserve(target);
                gsap.fromTo(target, from, { clearProps: 'transform', ...to, duration, ease, delay: Number(target.dataset.delay ?? 0) });
            });
        },
        { threshold: 0.25 },
    );

    items.forEach((item) => {
        item.style.animation = 'none';
        seen.observe(item);
    });
};
