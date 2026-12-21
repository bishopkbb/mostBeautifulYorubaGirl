const wide = window.matchMedia('(min-width: 1024px)');

/** The menu panel of a phone is a native dialog: it traps focus, closes on Escape and dims the page by itself. */
export default () => ({
    init() {
        wide.addEventListener('change', (event) => {
            if (event.matches) {
                this.close();
            }
        });
    },

    open() {
        this.$refs.panel.showModal();
    },

    close() {
        this.$refs.panel.close();
    },

    dismiss(event) {
        if (event.target === this.$refs.panel) {
            this.close();
        }
    },
});
