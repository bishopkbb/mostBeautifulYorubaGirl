/** A menu group opens on hover with a mouse, on click or tap, and closes on Escape or when focus leaves it. */
export default () => ({
    isOpen: false,
    timer: null,

    show(event) {
        if (event.pointerType === 'mouse') {
            clearTimeout(this.timer);
            this.isOpen = true;
        }
    },

    hide(event) {
        if (event.pointerType === 'mouse') {
            this.timer = setTimeout(() => {
                this.isOpen = false;
            }, 120);
        }
    },

    toggle() {
        this.isOpen = !this.isOpen;
    },

    leave(event) {
        if (!this.$el.contains(event.relatedTarget)) {
            this.isOpen = false;
        }
    },

    escape() {
        this.isOpen = false;
        this.$el.querySelector('button').focus();
    },

    get expanded() {
        return this.isOpen ? 'true' : 'false';
    },
});
