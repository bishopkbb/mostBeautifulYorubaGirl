@php
    // Placeholders until the contestant tables exist (F6): the number is the state code and a running number, as the real ones will be. No vote counts, ever (D-11).
    $cards = [
        ['code' => 'LAG-01', 'image' => 'contestant-lag', 'state' => __('ui.state_lag')],
        ['code' => 'OYO-01', 'image' => 'contestant-oyo', 'state' => __('ui.state_oyo')],
        ['code' => 'OSU-01', 'image' => 'contestant-osu', 'state' => __('ui.state_osu')],
        ['code' => 'EKI-01', 'image' => 'contestant-eki', 'state' => __('ui.state_eki')],
    ];
@endphp
<section aria-labelledby="contestants-title" class="overflow-x-clip px-6 pb-24 pt-8 md:pb-36 md:pt-16">
    <div class="mx-auto max-w-6xl">
        <h2 id="contestants-title" data-scroll="focus" class="text-center font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight text-heading">{{ __('ui.contestants_title') }}</h2>
        <p data-scroll data-delay="0.15" class="mx-auto mt-5 max-w-xl text-balance text-center text-[1.0625rem] leading-relaxed text-ink-muted">{{ __('ui.contestants_lead') }}</p>

        <ul class="mt-14 grid grid-cols-2 gap-4 md:mt-20 md:grid-cols-4 md:gap-6">
            @foreach ($cards as $index => $card)
                <li data-scroll data-delay="{{ number_format($index * 0.12, 2) }}">
                    <a href="{{ url('/'.app()->getLocale().'/contestants') }}" class="group relative block aspect-[3/4] overflow-hidden bg-scrim focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">
                        <img
                            src="{{ asset('images/'.$card['image'].'.webp') }}"
                            srcset="{{ asset('images/'.$card['image'].'-sm.webp') }} 300w, {{ asset('images/'.$card['image'].'.webp') }} 600w"
                            sizes="(min-width: 768px) 22vw, 46vw"
                            alt="{{ __('ui.contestants_alt', ['state' => $card['state']]) }}"
                            width="600" height="800" loading="lazy"
                            class="size-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-105 group-focus-visible:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-linear-to-t from-scrim/90 via-scrim/75 to-transparent px-4 pb-4 pt-14 text-on-media">
                            <span class="block text-[0.7rem] font-bold uppercase tracking-[0.22em] text-gold-bright">{{ $card['code'] }}</span>
                            <span class="mt-1 block font-serif text-2xl italic">{{ $card['state'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <p data-scroll class="mt-14 text-center">
            <a href="{{ url('/'.app()->getLocale().'/contestants') }}" class="inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.contestants_all') }}</a>
        </p>
    </div>
</section>
