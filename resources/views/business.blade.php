@php
    $locale = app()->getLocale();
    $email = config()->string('site.contact.email');
    $phone = config()->string('site.contact.phone');
    $why = [
        [__('ui.business_why1_t'), __('ui.business_why1_p')],
        [__('ui.business_why2_t'), __('ui.business_why2_p')],
        [__('ui.business_why3_t'), __('ui.business_why3_p')],
        [__('ui.business_why4_t'), __('ui.business_why4_p')],
    ];
    $ways = [
        [__('ui.business_way1_t'), __('ui.business_way1_p')],
        [__('ui.business_way2_t'), __('ui.business_way2_p')],
        [__('ui.business_way3_t'), __('ui.business_way3_p')],
        [__('ui.business_way4_t'), __('ui.business_way4_p')],
        [__('ui.business_way5_t'), __('ui.business_way5_p')],
    ];
    $pending = [__('ui.business_tbc1'), __('ui.business_tbc2'), __('ui.business_tbc3')];
@endphp
<x-page :title="__('ui.business_meta_title')" :description="__('ui.business_meta_description')" path="/business">
    <x-page-hero :eyebrow="__('ui.business_eyebrow')" :title="__('ui.business_title')" :intro="__('ui.business_intro')" image="part-culture" />

    <div class="overflow-x-clip px-6 py-20 md:py-28">
        <div class="mx-auto max-w-6xl">
            <section aria-labelledby="why-title">
                <h2 id="why-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.business_why_title') }}</h2>
                <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($why as [$title, $text])
                        <li data-scroll data-delay="{{ number_format($loop->index * 0.1, 2) }}" class="border-t-2 border-gold pt-6">
                            <h3 class="font-serif text-[1.4rem] font-light leading-snug text-heading">{{ $title }}</h3>
                            <p class="mt-3 leading-relaxed text-ink-muted">{{ $text }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section aria-labelledby="ways-title" class="mt-24 md:mt-32">
                <h2 id="ways-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.business_ways_title') }}</h2>
                <p data-scroll class="mx-auto mt-4 max-w-2xl text-center leading-relaxed text-ink-muted">{{ __('ui.business_ways_intro') }}</p>
                <ol class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ways as [$title, $text])
                        <li data-scroll data-delay="{{ number_format(($loop->index % 3) * 0.1, 2) }}" class="flex gap-5 border border-outline/40 p-7">
                            <span aria-hidden="true" class="w-8 flex-none font-serif text-4xl italic leading-none text-accent/80">{{ $loop->iteration }}</span>
                            <div>
                                <h3 class="font-serif text-[1.4rem] font-light leading-snug text-heading">{{ $title }}</h3>
                                <p class="mt-2 leading-relaxed text-ink-muted">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <div data-scroll class="mx-auto mt-10 max-w-3xl border border-dashed border-ink-muted/60 p-7 md:p-9">
                    <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.rules_tbc') }}</p>
                    <h3 class="mt-4 font-serif text-[clamp(1.4rem,2.4vw,1.9rem)] font-light leading-tight text-heading">{{ __('ui.business_tbc_title') }}</h3>
                    <p class="mt-3 leading-relaxed text-ink-muted">{{ __('ui.business_tbc_intro') }}</p>
                    <ul class="mt-6 space-y-3">
                        @foreach ($pending as $item)
                            <li class="flex gap-4 leading-relaxed text-ink"><span aria-hidden="true" class="mt-[0.65rem] size-2 flex-none rotate-45 border border-ink-muted"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>
    </div>

    <x-sponsors :cta="false" />

    <section aria-labelledby="enquire-title" class="overflow-x-clip bg-scrim px-6 py-20 text-center text-on-media md:py-28">
        <div class="mx-auto max-w-2xl">
            <h2 id="enquire-title" data-scroll="focus" class="font-serif text-[clamp(1.75rem,3.6vw,3rem)] font-light leading-tight">{{ __('ui.business_cta_title') }}</h2>
            <p data-scroll data-delay="0.1" class="mt-5 text-[1.0625rem] leading-relaxed text-on-media/85">{{ __('ui.business_cta_text') }}</p>
            <p data-scroll data-delay="0.2" class="mt-9"><a href="{{ url("/$locale/contact") }}" class="inline-flex rounded-sm bg-gold px-8 py-3.5 text-[0.75rem] font-bold uppercase tracking-[0.16em] text-on-gold hover:bg-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus">{{ __('ui.business_cta_button') }}</a></p>
            <p data-scroll data-delay="0.3" class="mt-10 text-[0.8rem] uppercase tracking-[0.18em] text-on-media/70">{{ __('ui.business_cta_or') }}</p>
            <p data-scroll data-delay="0.35" class="mt-3 flex flex-wrap justify-center gap-x-8 gap-y-2 text-[1rem]">
                <a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center border-b border-gold-bright/60 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus [overflow-wrap:anywhere]">{{ $email }}</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex min-h-11 items-center border-b border-gold-bright/60 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus">{{ $phone }}</a>
            </p>
        </div>
    </section>
</x-page>
