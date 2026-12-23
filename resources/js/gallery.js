const SWIPE = 50;

/**
 * Chooses the finale whose photographs are shown, and opens a photograph large in a native dialog that has previous and next,
 * the arrow keys, a swipe and the Escape key. Every photograph is also a plain link to its large picture, so without scripts
 * it still opens, in the browser's own viewer.
 */
export default () => ({
    ready: false,
    edition: 'all',
    shown: 0,
    total: 0,
    index: 0,
    caption: '',
    position: '',
    from: 0,

    init() {
        this.items = [...this.$root.querySelectorAll('[data-photo]')];
        this.total = this.items.length;
        this.shown = this.total;
        this.ready = true;
    },

    visible() {
        return this.items.filter((item) => !item.hidden);
    },

    choose(event) {
        this.edition = event.currentTarget.dataset.edition;
        this.items.forEach((item) => {
            item.hidden = !(this.edition === 'all' || item.dataset.edition === this.edition);
        });
        this.shown = this.visible().length;
        this.$root.querySelectorAll('[data-edition-button]').forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.edition === this.edition));
        });
    },

    open(event) {
        event.preventDefault();
        this.index = this.visible().indexOf(event.currentTarget.closest('[data-photo]'));
        this.show();
        this.$refs.viewer.showModal();
    },

    show() {
        const items = this.visible();
        const link = items[this.index].querySelector('a');
        const small = link.querySelector('img');
        const big = this.$refs.big;

        big.src = link.href;
        big.alt = small.alt;
        big.width = Number(link.dataset.width);
        big.height = Number(link.dataset.height);
        this.caption = link.dataset.caption;
        this.position = `${this.index + 1} / ${items.length}`;

        [-1, 1].forEach((step) => {
            const neighbour = items[(this.index + step + items.length) % items.length].querySelector('a');

            new Image().src = neighbour.href;
        });
    },

    previous() {
        this.index = (this.index - 1 + this.visible().length) % this.visible().length;
        this.show();
    },

    next() {
        this.index = (this.index + 1) % this.visible().length;
        this.show();
    },

    close() {
        this.$refs.viewer.close();
    },

    key(event) {
        if (event.key === 'ArrowLeft') {
            this.previous();
        } else if (event.key === 'ArrowRight') {
            this.next();
        }
    },

    outside(event) {
        if (event.target === this.$refs.viewer) {
            this.close();
        }
    },

    press(event) {
        this.from = event.clientX;
    },

    release(event) {
        const moved = event.clientX - this.from;

        if (Math.abs(moved) > SWIPE) {
            moved < 0 ? this.next() : this.previous();
        }
    },

    get waiting() {
        return !this.ready;
    },

    get summary() {
        return this.$root.dataset.summary.replace(':shown', String(this.shown)).replace(':total', String(this.total));
    },
});
