@php
    $locale = app()->getLocale();
    $parts = [
        ['no' => 1, 'image' => 'part-register', 'link' => 'rules'],
        ['no' => 2, 'image' => 'part-culture', 'link' => 'about'],
        ['no' => 3, 'image' => 'part-finale', 'link' => 'tickets'],
    ];
@endphp
<section aria-labelledby="parts-title" class="overflow-x-clip px-0 py-20 md:py-32">
    <h2 id="parts-title" data-scroll class="px-6 text-center font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight text-heading">{{ __('ui.parts_title') }}</h2>

    <div class="mt-14 space-y-16 md:mt-24 md:space-y-32">
        @foreach ($parts as $part)
            @php($n = $part['no'])
            <article class="grid md:min-h-[32.5rem] md:grid-cols-[45fr_55fr]">
                <div @class(['aspect-[5/4] overflow-hidden md:aspect-auto', 'md:order-2' => $n % 2 === 0])>
                    <img
                        src="{{ asset('images/'.$part['image'].'.webp') }}"
                        srcset="{{ asset('images/'.$part['image'].'-sm.webp') }} 500w, {{ asset('images/'.$part['image'].'.webp') }} 1000w"
                        sizes="(min-width: 768px) 45vw, 100vw"
                        alt="{{ __('ui.part'.$n.'_alt') }}"
                        width="1000" height="800" loading="lazy"
                        class="size-full object-cover">
                </div>

                <div class="flex items-center justify-center bg-panel px-6 py-14 text-center md:px-12">
                    <div class="max-w-sm">
                        <p data-scroll aria-hidden="true" class="-ml-24 font-serif text-5xl italic text-accent/80 md:text-6xl">{{ sprintf('%02d', $n) }}</p>
                        <h3 data-scroll data-delay="0.1" class="mt-2 text-balance font-serif text-[clamp(1.5rem,2.4vw,2rem)] font-light leading-snug text-heading">{{ __('ui.part'.$n.'_title') }}</h3>
                        <p data-scroll data-delay="0.2" class="mt-5 text-[0.95rem] leading-relaxed text-ink">{{ __('ui.part'.$n.'_text') }}</p>
                        <a data-scroll data-delay="0.3" href="{{ url('/'.$locale.'/'.$part['link']) }}" class="mt-8 inline-flex rounded-sm bg-scrim px-6 py-2.5 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.parts_more') }}</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
