@php
    $button = 'relative isolate overflow-hidden rounded-full border border-gold bg-scrim/60 px-8 py-3 text-[0.8rem] font-bold uppercase tracking-[0.14em] backdrop-blur-sm transition-colors duration-300 before:absolute before:inset-0 before:-z-10 before:bg-linear-to-b before:from-gold before:to-gold-deep before:transition-opacity before:duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus';
@endphp
<section
    x-data="heroVideo"
    data-pause="{{ __('ui.hero_pause') }}"
    data-play="{{ __('ui.hero_play') }}"
    data-sound-on="{{ __('ui.hero_sound_on') }}"
    data-sound-off="{{ __('ui.hero_sound_off') }}"
    class="relative isolate flex min-h-svh items-end justify-center overflow-hidden bg-scrim text-on-media"
>
    <img src="{{ $poster }}" alt="" width="1272" height="716" fetchpriority="high" class="absolute inset-0 size-full object-cover">
    <video
        x-ref="video"
        x-on:play="started"
        x-on:pause="stopped"
        x-on:error="failed"
        x-on:volumechange="volumeChanged"
        @if ($video) data-src="{{ $video }}" @endif
        muted
        loop
        playsinline
        preload="none"
        aria-hidden="true"
        tabindex="-1"
        class="absolute inset-0 z-10 size-full object-cover"
    ></video>
    {{-- Only two fades touch the video: a light one at the top for the menu, and one rising from the bottom that sits behind the words and buttons. The middle of the picture stays untouched. --}}
    <div class="absolute inset-x-0 top-0 z-20 h-36 bg-linear-to-b from-scrim/60 to-transparent"></div>
    <div data-fade="bottom" class="absolute inset-x-0 bottom-0 z-20 h-1/2 bg-linear-to-t from-scrim/75 via-scrim/45 via-60% to-transparent"></div>

    <div class="relative z-30 mx-auto flex max-w-4xl flex-col items-center px-6 pb-36 text-center">
        <h1 class="[text-shadow:0_0_3px_var(--color-scrim),0_0_10px_var(--color-scrim),0_2px_24px_var(--color-scrim)]">
            <span data-reveal class="block text-[clamp(0.75rem,1.3vw,0.95rem)] font-bold uppercase tracking-[0.32em] text-gold-bright">{{ __('ui.hero_eyebrow') }}</span>
            <span data-reveal class="mt-5 block text-balance text-[clamp(1.75rem,4.2vw,3.5rem)] font-extrabold uppercase leading-[1.05] tracking-tight">{{ __('ui.hero_headline') }}</span>
            <span data-reveal class="mt-1 block font-serif text-[clamp(1.5rem,3.6vw,3rem)] italic leading-tight text-gold-bright">{{ __('ui.hero_accent') }}</span>
        </h1>

    {{-- The filled look follows the pointer or the keyboard focus: Register is filled until the other button is pointed at or focused, then they swap. --}}
    <div data-reveal class="group/cta mt-10 flex flex-wrap items-center justify-center gap-4">
        <a href="{{ $register }}" class="{{ $button }} text-on-gold before:opacity-100 group-has-[[data-cta=second]:hover]/cta:text-on-media group-has-[[data-cta=second]:hover]/cta:before:opacity-0 group-has-[[data-cta=second]:focus-visible]/cta:text-on-media group-has-[[data-cta=second]:focus-visible]/cta:before:opacity-0 hover:brightness-110">{{ __('ui.hero_register') }}</a>
        <a href="{{ $contestants }}" data-cta="second" class="{{ $button }} text-on-media before:opacity-0 hover:text-on-gold hover:before:opacity-100 focus-visible:text-on-gold focus-visible:before:opacity-100">{{ __('ui.hero_contestants') }}</a>
    </div>
    </div>

    <a href="#welcome" data-breathe aria-label="{{ __('ui.scroll_down') }}" class="absolute bottom-5 left-1/2 z-30 inline-flex size-11 -translate-x-1/2 items-center justify-center rounded-full text-on-media focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">
        <x-icon name="chevron" class="size-8" />
    </a>

    <div x-show="active" x-cloak class="absolute bottom-6 right-6 z-30 flex gap-3">
        <button
            type="button"
            x-on:click="toggleSound"
            x-bind:aria-label="soundLabel"
            aria-label="{{ __('ui.hero_sound_on') }}"
            class="inline-flex size-11 items-center justify-center rounded-full border border-on-media/60 bg-scrim/50 text-on-media hover:bg-scrim/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus"
        >
            <x-icon name="volume-off" x-show="muted" class="size-5" />
            <x-icon name="volume" x-show="unmuted" class="size-5" />
        </button>
        <button
            type="button"
            x-on:click="toggle"
            x-bind:aria-label="label"
            aria-label="{{ __('ui.hero_pause') }}"
            class="inline-flex size-11 items-center justify-center rounded-full border border-on-media/60 bg-scrim/50 text-on-media hover:bg-scrim/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus"
        >
            <x-icon name="pause" x-show="playing" class="size-5" />
            <x-icon name="play" x-show="notPlaying" class="size-5" />
        </button>
    </div>
</section>
