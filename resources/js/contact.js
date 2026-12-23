const TOPIC = 'MBYG website';
const SHORTEST = 10;
const LONGEST = 1500;

/**
 * Checks the enquiry in the browser and then hands it to the visitor's own email app, written and addressed to the pageant.
 * Nothing is sent from here: the form has no server to send to until the dashboard exists (F6.6), and it says so. Without
 * scripts the form is not shown and the page offers the email address and the phone number.
 */
export default () => ({
    ready: false,
    failed: false,
    opened: false,

    init() {
        this.ready = true;
    },

    field(name) {
        return this.$root.elements[name];
    },

    problem(name) {
        const value = this.field(name).value.trim();

        if (name === 'name') {
            return value === '' ? 'required' : null;
        }

        if (name === 'email') {
            if (value === '') {
                return 'required';
            }

            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) ? null : 'invalid';
        }

        if (value === '') {
            return 'required';
        }

        return value.length < SHORTEST ? 'short' : null;
    },

    check() {
        let first = null;

        ['name', 'email', 'message'].forEach((name) => {
            const problem = this.problem(name);
            const input = this.field(name);
            const error = this.$root.querySelector(`[data-error="${name}"]`);

            input.setAttribute('aria-invalid', String(problem !== null));
            error.hidden = problem === null;
            error.textContent = problem === null ? '' : error.dataset[problem];

            if (problem !== null && first === null) {
                first = input;
            }
        });

        return first;
    },

    submit(event) {
        event.preventDefault();
        this.opened = false;

        const first = this.check();

        this.failed = first !== null;

        if (first !== null) {
            first.focus();

            return;
        }

        const form = this.$root;
        const topic = form.elements.topic.selectedOptions[0].textContent.trim();
        const body = `${form.elements.message.value.trim().slice(0, LONGEST)}\n\n${form.elements.name.value.trim()}\n${form.elements.email.value.trim()}`;
        const link = `mailto:${form.dataset.mailto}?subject=${encodeURIComponent(`${TOPIC}: ${topic}`)}&body=${encodeURIComponent(body)}`;

        this.$refs.again.href = link;
        this.opened = true;
        window.location.href = link;
    },

    get invalid() {
        return this.failed;
    },

    get waiting() {
        return !this.ready;
    },

    get notOpened() {
        return !this.opened;
    },
});
