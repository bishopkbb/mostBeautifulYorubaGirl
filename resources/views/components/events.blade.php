@php($next = $events[0] ?? null)
<section aria-labelledby="events-title" class="overflow-x-clip bg-scrim px-6 py-24 text-on-media md:py-32">
    <div class="mx-auto max-w-6xl">
        <h2 id="events-title" data-scroll="focus" class="text-center font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight">{{ __('ui.events_title') }}</h2>

        @if ($next)
            <div class="mt-12 text-center md:mt-16">
                <p data-scroll data-delay="0.1" class="text-[0.75rem] font-bold uppercase tracking-[0.28em] text-gold-bright">{{ __('ui.events_next') }}</p>

                <p class="sr-only">{{ $next['title'] }}, {{ $next['date'] }}</p>
                <x-countdown :target="$next['starts_at']" :now="$now" data-scroll data-delay="0.2" />

                <p data-scroll data-delay="0.3" class="mt-8 font-serif text-[clamp(1.25rem,2.4vw,1.75rem)]">
                    {{ $next['title'] }}<span class="text-on-media/70"> · {{ $next['date'] }}</span>
                </p>
            </div>

            <ul class="mx-auto mt-14 flex max-w-4xl flex-wrap justify-center gap-5 md:mt-20">
                @foreach ($events as $index => $event)
                    <li data-scroll data-delay="{{ number_format($index * 0.12, 2) }}" class="flex w-full flex-col justify-between border border-on-media/25 p-7 text-center md:w-[calc(50%-0.625rem)] md:p-9">
                        <div>
                            @if ($event['sample'])
                                <p class="mb-3 text-[0.62rem] font-bold uppercase tracking-[0.2em] text-on-media/70">{{ __('ui.events_sample') }}</p>
                            @endif
                            <h3 class="font-serif text-2xl font-light">{{ $event['title'] }}</h3>
                            <p class="mt-2 text-[0.95rem] text-on-media/80">{{ $event['date'] }}</p>
                        </div>
                        <div class="mt-6">
                            @if ($event['available'])
                                <p class="text-[0.7rem] font-bold uppercase tracking-[0.18em] text-gold-bright">{{ __('ui.events_available') }}</p>
                                <a href="{{ $tickets }}" class="mt-4 inline-flex rounded-sm bg-on-media px-6 py-2.5 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-scrim hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.events_tickets') }}</a>
                            @else
                                <p class="text-[0.7rem] font-bold uppercase tracking-[0.18em] text-on-media/70">{{ __('ui.events_sold_out') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p data-scroll class="mx-auto mt-10 max-w-md text-center font-serif text-xl italic text-on-media/80">{{ __('ui.events_none') }}</p>
        @endif
    </div>
</section>
