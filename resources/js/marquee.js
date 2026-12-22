/** Lets the visitor stop a strip that moves by itself, as accessibility rules require for anything that moves for more than five seconds. */
export default () => ({
    paused: false,

    toggle() {
        this.paused = !this.paused;
    },

    get label() {
        return this.paused ? this.$root.dataset.play : this.$root.dataset.pause;
    },
});
