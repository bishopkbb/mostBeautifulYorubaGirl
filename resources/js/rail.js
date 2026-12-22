const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
const DRAG_START = 6;

/**
 * A row that scrolls sideways: by touch as it is, by the arrows, by the arrow keys on the focused row, and by dragging
 * with a mouse. A drag never counts as a click, so letting go over a card does not open it.
 */
export default () => ({
    atStart: true,
    atEnd: false,
    pressed: false,
    moved: false,
    from: 0,
    origin: 0,

    init() {
        this.$refs.track.addEventListener('scroll', () => this.follow(), { passive: true });
        this.follow();
    },

    follow() {
        const { track } = this.$refs;

        this.atStart = track.scrollLeft < 4;
        this.atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    },

    page(direction) {
        const { track } = this.$refs;

        track.scrollBy({ left: direction * track.clientWidth * 0.85, behavior: reduced.matches ? 'auto' : 'smooth' });
    },

    previous() {
        this.page(-1);
    },

    next() {
        this.page(1);
    },

    key(event) {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            this.page(event.key === 'ArrowLeft' ? -1 : 1);
        }
    },

    press(event) {
        if (event.pointerType !== 'mouse' || event.button !== 0) {
            return;
        }

        this.pressed = true;
        this.moved = false;
        this.from = event.clientX;
        this.origin = this.$refs.track.scrollLeft;
    },

    drag(event) {
        if (!this.pressed) {
            return;
        }

        const distance = event.clientX - this.from;

        if (Math.abs(distance) > DRAG_START) {
            this.moved = true;
            this.$refs.track.style.scrollSnapType = 'none';
            this.$refs.track.style.scrollBehavior = 'auto';
        }

        if (this.moved) {
            this.$refs.track.scrollLeft = this.origin - distance;
        }
    },

    release() {
        if (!this.pressed) {
            return;
        }

        this.pressed = false;
        this.$refs.track.style.scrollSnapType = '';
        this.$refs.track.style.scrollBehavior = '';
    },

    guard(event) {
        if (this.moved) {
            event.preventDefault();
            this.moved = false;
        }
    },
});
