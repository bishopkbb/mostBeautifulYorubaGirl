@php($locale = app()->getLocale())
<x-page :title="__('ui.about_meta_title')" :description="__('ui.about_meta_description')" path="/about">
    <x-page-hero :eyebrow="__('ui.about_eyebrow')" :title="__('ui.about_title')" :intro="__('ui.about_intro')" image="page-about" />

    <section aria-labelledby="story-title" class="overflow-x-clip px-6 py-20 md:py-32">
        <div class="mx-auto grid max-w-6xl gap-10 md:grid-cols-[1fr_1.4fr] md:gap-20">
            <div>
                <h2 id="story-title" data-scroll="focus" class="text-balance font-serif text-[clamp(2rem,4vw,3.25rem)] font-light leading-tight text-heading">{{ __('ui.about_story_title') }}</h2>
                <div data-scroll="rule" data-delay="0.15" class="mt-6 h-px w-20 bg-gold"></div>
            </div>
            <div class="space-y-6 text-[1.0625rem] leading-[1.8] text-ink">
                <p data-scroll="glide-right" data-delay="0.1">{{ __('ui.about_p1') }}</p>
                <p data-scroll data-delay="0.2">{{ __('ui.about_p2') }}</p>
                <p data-scroll data-delay="0.3">{{ __('ui.about_p3') }}</p>
            </div>
        </div>
    </section>

    <section aria-labelledby="pillars-title" class="overflow-x-clip bg-panel px-6 py-20 md:py-28">
        <div class="mx-auto max-w-6xl">
            <h2 id="pillars-title" data-scroll="focus" class="text-center font-serif text-[clamp(2rem,4vw,3.25rem)] font-light leading-tight text-heading">{{ __('ui.about_pillars_title') }}</h2>
            <ul class="mt-14 grid gap-10 md:mt-20 md:grid-cols-3 md:gap-8">
                @foreach ([
                    ['title' => __('ui.about_pillar1_title'), 'text' => __('ui.about_pillar1_text')],
                    ['title' => __('ui.about_pillar2_title'), 'text' => __('ui.about_pillar2_text')],
                    ['title' => __('ui.about_pillar3_title'), 'text' => __('ui.about_pillar3_text')],
                ] as $index => $pillar)
                    <li data-scroll data-delay="{{ number_format($index * 0.15, 2) }}" class="text-center">
                        <p aria-hidden="true" class="font-serif text-6xl italic text-accent/80">{{ sprintf('%02d', $index + 1) }}</p>
                        <h3 class="mt-3 font-serif text-2xl font-light text-heading">{{ $pillar['title'] }}</h3>
                        <p class="mx-auto mt-4 max-w-xs leading-relaxed text-ink">{{ $pillar['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section aria-labelledby="lead-title" class="overflow-x-clip px-6 py-20 md:py-32">
        <div class="mx-auto flex max-w-4xl flex-col items-center gap-10 text-center md:flex-row md:gap-16 md:text-left">
            <img
                data-scroll="zoom"
                src="{{ asset('images/convener-sm.webp') }}"
                alt="{{ __('ui.convener_alt') }}"
                width="480" height="600" loading="lazy"
                class="aspect-[4/5] w-56 flex-none rounded-full object-cover object-[50%_20%] md:w-64">
            <div>
                <h2 id="lead-title" data-scroll class="font-serif text-[clamp(1.75rem,3.2vw,2.5rem)] font-light leading-tight text-heading">{{ __('ui.about_lead_title') }}</h2>
                <p data-scroll data-delay="0.1" class="mt-4 text-[1.0625rem] leading-relaxed text-ink">{{ __('ui.about_lead_text') }}</p>
                <div data-scroll data-delay="0.2" class="mt-8 flex flex-wrap justify-center gap-4 md:justify-start">
                    <a href="{{ url("/$locale#convener") }}" class="inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.about_lead_message') }}</a>
                    <a href="{{ url("/$locale/contact") }}" class="inline-flex rounded-sm border border-outline px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.nav_contact') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="cta-title" class="overflow-x-clip bg-scrim px-6 py-20 text-center text-on-media md:py-28">
        <div class="mx-auto max-w-2xl">
            <h2 id="cta-title" data-scroll="focus" class="font-serif text-[clamp(2rem,4vw,3.25rem)] font-light leading-tight">{{ __('ui.about_cta_title') }}</h2>
            <p data-scroll data-delay="0.1" class="mt-5 text-[1.0625rem] leading-relaxed text-on-media/85">{{ __('ui.about_cta_text') }}</p>
            <div data-scroll data-delay="0.2" class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ url("/$locale/edition") }}" class="inline-flex rounded-sm bg-on-media px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-scrim hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.about_cta_edition') }}</a>
                <a href="{{ url("/$locale/rules") }}" class="inline-flex rounded-sm border border-gold-bright px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-gold-bright hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.edition_rules') }}</a>
            </div>
        </div>
    </section>
</x-page>
