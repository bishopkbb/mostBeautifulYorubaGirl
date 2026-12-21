/** Over a hero the bar is clear. After a little scrolling it turns solid. On other pages it is always solid. */
export default () => ({
    scrolled: false,
    overlay: false,

    init() {
        this.overlay = this.$el.dataset.overlay === 'true';

        const update = () => {
            this.scrolled = window.scrollY > 24;
        };
        update();
        window.addEventListener('scroll', update, { passive: true });
    },

    get state() {
        return this.overlay && !this.scrolled ? 'clear' : 'solid';
    },
});
