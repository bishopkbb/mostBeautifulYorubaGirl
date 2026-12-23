@php
    $locale = app()->getLocale();
    $email = config()->string('site.contact.email');
    $phone = config()->string('site.contact.phone');
    $services = [
        [__('ui.services_s1_t'), __('ui.services_s1_p'), __('ui.services_s1_seen')],
        [__('ui.services_s2_t'), __('ui.services_s2_p'), __('ui.services_s2_seen')],
        [__('ui.services_s3_t'), __('ui.services_s3_p'), __('ui.services_s3_seen')],
        [__('ui.services_s4_t'), __('ui.services_s4_p'), __('ui.services_s4_seen')],
        [__('ui.services_s5_t'), __('ui.services_s5_p'), __('ui.services_s5_seen')],
        [__('ui.services_s6_t'), __('ui.services_s6_p'), __('ui.services_s6_seen')],
    ];
    $how = [__('ui.services_how_1'), __('ui.services_how_2'), __('ui.services_how_3')];
    $pending = [__('ui.services_tbc_1'), __('ui.services_tbc_2'), __('ui.services_tbc_3'), __('ui.services_tbc_4')];
@endphp
<x-page :title="__('ui.services_meta_title')" :description="__('ui.services_meta_description')" path="/services">
    <x-page-hero :eyebrow="__('ui.services_eyebrow')" :title="__('ui.services_title')" :intro="__('ui.services_intro')" image="page-services" />

    <div class="overflow-x-clip px-6 py-20 md:py-28">
        <div class="mx-auto max-w-6xl">
            <section aria-labelledby="what-title">
                <h2 id="what-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.services_what_title') }}</h2>
                <ul class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as [$title, $text, $seen])
                        <li data-scroll data-delay="{{ number_format(($loop->index % 3) * 0.1, 2) }}" class="flex flex-col border border-outline/40 p-7">
                            <h3 class="font-serif text-[1.5rem] font-light leading-snug text-heading">{{ $title }}</h3>
                            <p class="mt-3 flex-1 leading-relaxed text-ink-muted">{{ $text }}</p>
                            <p class="mt-5 border-t border-outline/30 pt-4 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-accent">{{ __('ui.services_seen') }} {{ $seen }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section aria-labelledby="how-title" class="mx-auto mt-24 max-w-3xl md:mt-32">
                <h2 id="how-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.services_how_title') }}</h2>
                <ol class="mt-10 space-y-5">
                    @foreach ($how as $step)
                        <li data-scroll data-delay="{{ number_format($loop->index * 0.08, 2) }}" class="flex gap-5 text-[1.0625rem] leading-relaxed text-ink">
                            <span aria-hidden="true" class="w-8 flex-none font-serif text-3xl italic leading-none text-accent/80">{{ $loop->iteration }}</span>
                            <p>{{ $step }}</p>
                        </li>
                    @endforeach
                </ol>

                <div data-scroll class="mt-14 border border-dashed border-ink-muted/60 p-7 md:p-9">
                    <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.rules_tbc') }}</p>
                    <h3 class="mt-4 font-serif text-[clamp(1.4rem,2.4vw,1.9rem)] font-light leading-tight text-heading">{{ __('ui.services_tbc_title') }}</h3>
                    <p class="mt-3 leading-relaxed text-ink-muted">{{ __('ui.services_tbc_intro') }}</p>
                    <ul class="mt-6 space-y-3">
                        @foreach ($pending as $item)
                            <li class="flex gap-4 leading-relaxed text-ink"><span aria-hidden="true" class="mt-[0.65rem] size-2 flex-none rotate-45 border border-ink-muted"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>
    </div>

    <section aria-labelledby="enquire-title" class="overflow-x-clip bg-scrim px-6 py-20 text-center text-on-media md:py-28">
        <div class="mx-auto max-w-2xl">
            <h2 id="enquire-title" data-scroll="focus" class="font-serif text-[clamp(1.75rem,3.6vw,3rem)] font-light leading-tight">{{ __('ui.services_cta_title') }}</h2>
            <p data-scroll data-delay="0.1" class="mt-5 text-[1.0625rem] leading-relaxed text-on-media/85">{{ __('ui.services_cta_text') }}</p>
            <p data-scroll data-delay="0.2" class="mt-9"><a href="{{ url("/$locale/contact") }}" class="inline-flex rounded-sm bg-gold px-8 py-3.5 text-[0.75rem] font-bold uppercase tracking-[0.16em] text-on-gold hover:bg-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus">{{ __('ui.business_cta_button') }}</a></p>
            <p data-scroll data-delay="0.3" class="mt-10 text-[0.8rem] uppercase tracking-[0.18em] text-on-media/70">{{ __('ui.business_cta_or') }}</p>
            <p data-scroll data-delay="0.35" class="mt-3 flex flex-wrap justify-center gap-x-8 gap-y-2 text-[1rem]">
                <a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center border-b border-gold-bright/60 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus [overflow-wrap:anywhere]">{{ $email }}</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex min-h-11 items-center border-b border-gold-bright/60 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus">{{ $phone }}</a>
            </p>
            <p data-scroll data-delay="0.4" class="mt-12 text-[0.95rem] text-on-media/80">{{ __('ui.services_sponsor') }} <a href="{{ url("/$locale/business") }}" class="border-b border-gold-bright/60 font-bold hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-media-focus">{{ __('ui.services_sponsor_link') }}</a></p>
        </div>
    </section>
</x-page>
