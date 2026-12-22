const SECOND = 1000;

/**
 * Counts down to a moment given by the server, and measures time against the server's clock, not the visitor's,
 * so a wrong clock on a phone cannot show the wrong time. Without scripts the page still names the date.
 */
export default () => ({
    left: 0,
    timer: null,
    counted: false,

    init() {
        const { target, now } = this.$root.dataset;
        const offset = Date.parse(now) - Date.now();

        this.target = Date.parse(target);
        this.clock = () => Date.now() + offset;
        this.tick();
        this.timer = window.setInterval(() => this.tick(), SECOND);
    },

    destroy() {
        window.clearInterval(this.timer);
    },

    tick() {
        this.left = Math.max(0, Math.floor((this.target - this.clock()) / SECOND));

        if (this.left > 0) {
            this.counted = true;
        } else {
            window.clearInterval(this.timer);

            // Only when the count ran down while the page was open: a page opened after the moment has nothing to wait for.
            if (this.counted && 'reload' in this.$root.dataset) {
                window.setTimeout(() => window.location.reload(), 1500 + Math.random() * 3000);
            }
        }
    },

    get days() {
        return String(Math.floor(this.left / 86400));
    },

    get hours() {
        return String(Math.floor((this.left % 86400) / 3600)).padStart(2, '0');
    },

    get minutes() {
        return String(Math.floor((this.left % 3600) / 60)).padStart(2, '0');
    },

    get seconds() {
        return String(this.left % 60).padStart(2, '0');
    },

    get over() {
        return this.left === 0;
    },
});
