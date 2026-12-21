import { gsap } from 'gsap';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

const from = {
    rise: { opacity: 0, y: 36 },
    rule: { opacity: 1, scaleX: 0, transformOrigin: 'left center' },
    glide: { opacity: 1, xPercent: -100 },
};

/**
 * Anything marked data-scroll plays once, the first time it is mostly in view: it rises, a rule draws across, and a block of text glides in from the left edge, as on the reference page.
 * data-delay (seconds) staggers neighbours. Without motion, or without the observer, everything simply shows.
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
                seen.unobserve(target);
                gsap.fromTo(target, from[target.dataset.scroll] ?? from.rise, {
                    opacity: 1,
                    y: 0,
                    scaleX: 1,
                    duration: target.dataset.scroll === 'rise' || !target.dataset.scroll ? 0.9 : 1.2,
                    delay: Number(target.dataset.delay ?? 0),
                    ease: target.dataset.scroll === 'glide' ? 'power3.inOut' : 'power3.out',
                    xPercent: 0,
                    clearProps: 'transform',
                });
            });
        },
        { threshold: 0.25 },
    );

    items.forEach((item) => {
        item.style.animation = 'none';
        seen.observe(item);
    });
};
