/**
 * Shows only the contestants of the state the visitor chooses. It works on cards that are already in the page, so without
 * scripts every contestant is shown and the choice of state is not offered.
 */
export default () => ({
    ready: false,
    state: 'all',
    shown: 0,
    total: 0,

    init() {
        this.cards = [...this.$root.querySelectorAll('[data-contestant]')];
        this.total = this.cards.length;
        this.shown = this.total;
        this.ready = true;
    },

    choose(event) {
        this.state = event.currentTarget.dataset.state;

        let visible = 0;
        this.cards.forEach((card) => {
            const show = this.state === 'all' || card.dataset.state === this.state;

            card.hidden = !show;
            visible += show ? 1 : 0;
        });
        this.shown = visible;

        this.$root.querySelectorAll('[data-state-button]').forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.state === this.state));
        });
    },

    get summary() {
        return this.$root.dataset.summary.replace(':shown', String(this.shown)).replace(':total', String(this.total));
    },
});
