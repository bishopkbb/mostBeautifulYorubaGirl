const MIN_PASSWORD = 10;
const YOUNGEST = 18;
const OLDEST = 28;

const digits = (value) => value.replace(/\D/g, '').length;

/** The whole years between a date of birth and today. */
const ageOf = (born, today = new Date()) => {
    let age = today.getFullYear() - born.getFullYear();

    if (today.getMonth() < born.getMonth() || (today.getMonth() === born.getMonth() && today.getDate() < born.getDate())) {
        age -= 1;
    }

    return age;
};

/**
 * The checks of the apply and the sign-in forms, in the browser. Each field names its rules in `data-rule`, and the words of
 * each message are in `data-m-*` on the form, in the language of the page. Nothing is sent: the accounts do not exist yet, so a
 * form that passes shows a notice saying so, and without scripts the form is not shown.
 */
export default () => ({
    ready: false,
    failed: false,
    passed: false,
    count: 0,
    reveal: false,

    init() {
        this.ready = true;
        this.fields = [...this.$root.querySelectorAll('[data-rule]')];
    },

    problem(field) {
        const rules = field.dataset.rule.split(' ');
        const value = field.type === 'file' ? field.files.length : field.type === 'checkbox' ? field.checked : field.value.trim();

        for (const rule of rules) {
            if (rule === 'required' && (value === '' || value === false || value === 0)) {
                return field.type === 'checkbox' ? 'checked' : field.type === 'file' ? 'file' : 'required';
            }

            if (value === '' || value === false || value === 0) {
                continue;
            }

            if (rule === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                return 'email';
            }

            if (rule === 'phone' && (!/^\+?[0-9\s()-]+$/.test(value) || digits(value) < 7 || digits(value) > 15)) {
                return 'phone';
            }

            if (rule === 'password' && value.length < MIN_PASSWORD) {
                return 'password';
            }

            if (rule === 'confirm' && value !== this.$root.elements[field.dataset.confirm].value) {
                return 'confirm';
            }

            if (rule === 'age') {
                const born = new Date(`${value}T00:00:00`);

                if (Number.isNaN(born.getTime()) || born > new Date()) {
                    return 'date';
                }

                const age = ageOf(born);

                if (age < YOUNGEST) {
                    return 'age-min';
                }

                if (age > OLDEST) {
                    return 'age-max';
                }
            }
        }

        return null;
    },

    check() {
        let first = null;
        let wrong = 0;

        this.fields.forEach((field) => {
            const problem = this.problem(field);
            const error = this.$root.querySelector(`[data-error-for="${field.id}"]`);

            field.setAttribute('aria-invalid', String(problem !== null));
            error.hidden = problem === null;
            error.textContent = problem === null ? '' : this.$root.dataset[`m${problem.replace(/(^|-)(\w)/g, (all, dash, letter) => letter.toUpperCase())}`];

            if (problem !== null) {
                wrong += 1;
                first ??= field;
            }
        });

        this.count = wrong;

        return first;
    },

    submit(event) {
        event.preventDefault();

        const first = this.check();

        this.failed = first !== null;
        this.passed = first === null;

        if (first !== null) {
            first.focus();
        }
    },

    togglePassword(event) {
        const input = this.$root.elements[event.currentTarget.dataset.target];

        this.reveal = input.type === 'password';
        input.type = this.reveal ? 'text' : 'password';
        event.currentTarget.setAttribute('aria-pressed', String(this.reveal));
        event.currentTarget.textContent = this.reveal ? this.$root.dataset.hide : this.$root.dataset.show;
    },

    sameNumber(event) {
        const whatsapp = this.$root.elements.whatsapp;

        whatsapp.readOnly = event.currentTarget.checked;

        if (event.currentTarget.checked) {
            whatsapp.value = this.$root.elements.phone.value;
        }
    },

    copyNumber() {
        if (this.$root.elements.same?.checked) {
            this.$root.elements.whatsapp.value = this.$root.elements.phone.value;
        }
    },

    get waiting() {
        return !this.ready;
    },

    get notFailed() {
        return !this.failed;
    },

    get notPassed() {
        return !this.passed;
    },

    get summary() {
        return this.$root.dataset.mCheck.replace(':count', String(this.count));
    },
});
