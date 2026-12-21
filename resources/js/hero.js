import { gsap } from 'gsap';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
const wide = window.matchMedia('(min-width: 768px)');

/**
 * The words blur in one after another. The video loads only on a wide screen, for a visitor who allows motion
 * and is not saving data, and the visitor can always pause it. Anyone else sees the poster.
 */
export default () => ({
    active: false,
    playing: false,
    paused: false,
    muted: true,

    init() {
        this.reveal();
        this.load();
    },

    reveal() {
        const parts = [...this.$el.querySelectorAll('[data-reveal]')];

        parts.forEach((part) => {
            part.style.animation = 'none';
        });

        if (reduced.matches) {
            parts.forEach((part) => {
                part.style.opacity = '1';
            });

            return;
        }

        gsap.fromTo(
            parts,
            { opacity: 0, y: 28, filter: 'blur(14px)' },
            { opacity: 1, y: 0, filter: 'blur(0px)', duration: 1.1, ease: 'power3.out', stagger: 0.22, clearProps: 'filter,transform' },
        );
    },

    load() {
        const video = this.$refs.video;
        const source = video.dataset.src;

        if (!source || !wide.matches || reduced.matches || navigator.connection?.saveData === true) {
            return;
        }

        video.src = source;
        this.active = true;
        video.play().catch(() => {
            this.active = false;
        });

        // Touching the edge of the screen counts as intersecting, so look at how much is really visible.
        new IntersectionObserver(([entry]) => {
            if (entry.intersectionRatio < 0.05) {
                video.pause();
            } else if (!this.paused) {
                video.play().catch(() => {});
            }
        }, { threshold: [0, 0.05] }).observe(video);
    },

    started() {
        this.playing = true;
    },

    stopped() {
        this.playing = false;
    },

    volumeChanged() {
        this.muted = this.$refs.video.muted;
    },

    toggleSound() {
        this.$refs.video.muted = !this.$refs.video.muted;
    },

    failed() {
        this.active = false;
    },

    toggle() {
        const video = this.$refs.video;

        this.paused = !video.paused;
        if (video.paused) {
            video.play();
        } else {
            video.pause();
        }
    },

    get unmuted() {
        return !this.muted;
    },

    get soundLabel() {
        return this.muted ? this.$root.dataset.soundOn : this.$root.dataset.soundOff;
    },

    get notPlaying() {
        return !this.playing;
    },

    get label() {
        return this.playing ? this.$root.dataset.pause : this.$root.dataset.play;
    },
});
