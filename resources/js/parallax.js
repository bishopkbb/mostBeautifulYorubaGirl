const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

/**
 * A picture marked data-parallax is taller than the frame that holds it and drifts through the frame as the page scrolls,
 * so it seems to sit behind the page. Without motion it just stays centred.
 */
export default () => {
    const pictures = [...document.querySelectorAll('[data-parallax]')];

    if (pictures.length === 0 || reduced.matches) {
        return;
    }

    let queued = false;
    const place = () => {
        queued = false;

        pictures.forEach((picture) => {
            const frame = picture.parentElement.getBoundingClientRect();

            if (frame.bottom < 0 || frame.top > window.innerHeight) {
                return;
            }

            const progress = (window.innerHeight - frame.top) / (window.innerHeight + frame.height);
            const spare = picture.offsetHeight - frame.height;

            picture.style.transform = `translate3d(0, ${((progress - 0.5) * spare).toFixed(1)}px, 0)`;
        });
    };

    window.addEventListener('scroll', () => {
        if (!queued) {
            queued = true;
            requestAnimationFrame(place);
        }
    }, { passive: true });
    window.addEventListener('resize', place);
    place();
};
