const KEY = 'theme';
const remembered = () => {
    try {
        const value = localStorage.getItem(KEY);

        return value === 'light' || value === 'dark' ? value : null;
    } catch {
        return null; // storage can be blocked: the light theme still applies
    }
};

export default () => ({
    theme: 'light',

    init() {
        this.theme = remembered() ?? 'light';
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
