const KEY = 'theme';
const deviceDark = window.matchMedia('(prefers-color-scheme: dark)');

const remembered = () => {
    try {
        const value = localStorage.getItem(KEY);

        return value === 'light' || value === 'dark' ? value : null;
    } catch {
        return null; // storage can be blocked: the device default still applies
    }
};

const device = () => (deviceDark.matches ? 'dark' : 'light');

export default () => ({
    theme: 'light',

    init() {
        this.theme = remembered() ?? device();
        deviceDark.addEventListener('change', () => {
            if (remembered() === null) {
                this.theme = device();
            }
        });
    },

    get isDark() {
        return this.theme === 'dark';
    },

    get isLight() {
        return this.theme === 'light';
    },

    get label() {
        return this.isDark ? this.$el.dataset.toLight : this.$el.dataset.toDark;
    },

    toggle() {
        this.theme = this.isDark ? 'light' : 'dark';
        document.documentElement.dataset.theme = this.theme;

        try {
            localStorage.setItem(KEY, this.theme);
        } catch {
            // storage can be blocked: the switch still works for this page
        }
    },
});
