const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

/**
 * A row of slides that snap into place. The arrows and the dots only scroll the row, so touch, the keyboard arrow keys
 * and a trackpad all work as well, and the dots follow whichever slide is showing. Nothing moves by itself.
 */
export default () => ({
    index: 0,
    count: 0,

    init() {
        this.count = this.$refs.track.children.length;
        this.$refs.track.addEventListener('scroll', () => this.follow(), { passive: true });
        this.follow();
    },

    follow() {
        const { track } = this.$refs;
        const shown = Math.round(track.scrollLeft / Math.max(track.clientWidth, 1));

        if (shown !== this.index || this.$refs.dots.querySelector('[aria-current]') === null) {
            this.index = shown;
            [...this.$refs.dots.children].forEach((dot, position) => {
                dot.toggleAttribute('aria-current', position === shown);
            });
        }
    },

    show(position) {
        const { track } = this.$refs;

        track.scrollTo({ left: ((position + this.count) % this.count) * track.clientWidth, behavior: reduced.matches ? 'auto' : 'smooth' });
    },

    previous() {
        this.show(this.index - 1);
    },

    next() {
        this.show(this.index + 1);
    },

    jump(event) {
        this.show(Number(event.currentTarget.dataset.position));
    },

    key(event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            this.previous();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            this.next();
        }
    },
});
