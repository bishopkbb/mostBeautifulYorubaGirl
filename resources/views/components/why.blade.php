<section aria-labelledby="why-title" class="relative isolate flex min-h-[34rem] items-center justify-center overflow-hidden px-6 py-24 md:min-h-[42rem]">
    <div data-scroll="zoom" class="absolute inset-0 -z-10 overflow-hidden bg-scrim">
        <img
            data-parallax
            src="{{ asset('images/why.webp') }}"
            srcset="{{ asset('images/why-sm.webp') }} 1000w, {{ asset('images/why.webp') }} 2000w"
            sizes="100vw"
            alt="{{ __('ui.why_alt') }}"
            width="2000" height="1156" loading="lazy"
            class="absolute inset-x-0 -top-[15%] h-[130%] w-full object-cover object-top">
    </div>

    {{-- A frosted card, as light as it can be while the words stay readable over the brightest part of this photograph (a test measures it). --}}
    <div data-scroll class="w-full max-w-xl rounded-sm bg-scrim/55 px-8 py-12 text-center text-on-media backdrop-blur-md md:px-14 md:py-16">
        <h2 id="why-title" class="[text-shadow:0_1px_12px_var(--color-scrim)] text-balance font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light uppercase leading-tight tracking-wide">{{ __('ui.why_title') }}</h2>
        <div data-scroll="rule" data-delay="0.2" class="mx-auto mt-6 h-px w-16 bg-gold-bright"></div>
        <p data-scroll data-delay="0.3" class="[text-shadow:0_1px_12px_var(--color-scrim)] mt-6 leading-relaxed">{{ __('ui.why_text') }}</p>
        <a data-scroll data-delay="0.4" href="{{ url('/'.app()->getLocale().'/about') }}" class="mt-8 inline-flex rounded-sm bg-on-media px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-scrim hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.why_more') }}</a>
    </div>
</section>
