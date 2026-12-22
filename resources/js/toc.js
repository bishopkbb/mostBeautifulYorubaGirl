/**
 * Marks, in a list of links to the sections of a long page, the one whose section the reader has reached.
 * Each section is marked data-toc-section and its link is `href="#its-id"`. Without scripts the links still work.
 */
export default () => ({
    init() {
        const sections = [...document.querySelectorAll('[data-toc-section]')];
        const links = [...this.$el.querySelectorAll('a[href^="#"]')];

        if (!('IntersectionObserver' in window) || sections.length === 0) {
            return;
        }

        const mark = (id) => links.forEach((link) => link.toggleAttribute('aria-current', link.getAttribute('href') === `#${id}`));
        const seen = new IntersectionObserver((entries) => {
            const reached = entries.filter((entry) => entry.isIntersecting).at(-1);

            if (reached) {
                mark(reached.target.id);
            }
        }, { rootMargin: '-15% 0px -70% 0px' });

        sections.forEach((section) => seen.observe(section));
    },
});
