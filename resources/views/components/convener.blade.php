<section id="convener" aria-labelledby="convener-title" class="grid overflow-x-clip md:grid-cols-2">
    <div class="order-2 px-6 py-16 md:order-1 md:px-12 md:py-28 lg:px-20">
        <div class="mx-auto max-w-md">
            <h2 id="convener-title" data-scroll class="text-center font-serif text-[clamp(1.5rem,2.6vw,2.25rem)] font-light uppercase tracking-wide text-heading">
                {{ __('ui.convener_pre') }} <em class="normal-case text-accent">{{ __('ui.convener_from') }}</em> {{ __('ui.convener_role') }}
            </h2>

            <div data-scroll="glide" class="mt-14 space-y-6 leading-[1.75] text-ink">
                <p>{{ __('ui.convener_p1') }}</p>
                <p>{{ __('ui.convener_p2') }}</p>
                <p>{{ __('ui.convener_p3') }}</p>
                <p>{{ __('ui.convener_p4') }}</p>
                <p>{{ __('ui.convener_p5') }}</p>
                <p>
                    {{ __('ui.convener_regards') }}<br>
                    <span class="font-serif text-xl italic text-accent">{{ __('ui.convener_name') }}</span><br>
                    <span class="text-[0.8rem] text-ink-muted">{{ __('ui.convener_alias') }}</span><br>
                    <span class="text-[0.8rem] italic text-ink-muted">{{ __('ui.convener_title') }}</span>
                </p>
            </div>

            <a data-scroll href="{{ url('/'.app()->getLocale().'/about') }}" class="mt-10 inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.nav_story') }}</a>
        </div>
    </div>

    {{-- The portrait stays pinned to the screen while the long message scrolls past it. --}}
    <div class="order-1 md:order-2">
        <div data-portrait class="aspect-[4/5] max-h-[36rem] overflow-hidden bg-scrim md:sticky md:top-0 md:aspect-auto md:max-h-none md:h-screen">
            <img
                src="{{ asset('images/convener.webp') }}"
                srcset="{{ asset('images/convener-sm.webp') }} 480w, {{ asset('images/convener.webp') }} 960w"
                sizes="(min-width: 768px) 50vw, 100vw"
                alt="{{ __('ui.convener_alt') }}"
                width="960" height="1200" loading="lazy"
                class="size-full object-cover">
        </div>
    </div>
</section>
