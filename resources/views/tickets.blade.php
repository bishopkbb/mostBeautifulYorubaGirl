@php
    $locale = app()->getLocale();
    $categories = [
        'general' => [__('ui.tickets_general'), __('ui.tickets_general_text')],
        'vip' => [__('ui.tickets_vip'), __('ui.tickets_vip_text')],
        'table' => [__('ui.tickets_table'), __('ui.tickets_table_text')],
    ];
    $how = [__('ui.tickets_how_1'), __('ui.tickets_how_2'), __('ui.tickets_how_3'), __('ui.tickets_how_4')];
@endphp
<x-page :title="__('ui.tickets_meta_title')" :description="__('ui.tickets_meta_description')" path="/tickets">
    <x-page-hero :eyebrow="__('ui.tickets_eyebrow')" :title="__('ui.tickets_title')" :intro="__('ui.tickets_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto max-w-6xl">
            @if ($events === [])
                <div data-scroll class="mx-auto max-w-xl border border-dashed border-ink-muted/60 p-8 text-center md:p-12">
                    <h2 class="font-serif text-[clamp(1.5rem,2.8vw,2.25rem)] font-light leading-tight text-heading">{{ __('ui.tickets_empty_title') }}</h2>
                    <p class="mt-4 leading-relaxed text-ink-muted">{{ __('ui.tickets_empty_text') }}</p>
                    <a href="{{ url("/$locale/edition") }}" class="mt-8 inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.nav_edition') }}</a>
                </div>
            @else
                <div class="space-y-16 md:space-y-24">
                    @foreach ($events as $event)
                        <article aria-labelledby="event-{{ $loop->index }}">
                            <header data-scroll class="bg-scrim px-6 py-10 text-center text-on-media md:px-12 md:py-14">
                                @if ($event['sample'])
                                    <p class="mb-3 text-[0.62rem] font-bold uppercase tracking-[0.2em] text-on-media/70">{{ __('ui.events_sample') }}</p>
                                @endif
                                <h2 id="event-{{ $loop->index }}" class="font-serif text-[clamp(1.75rem,3.6vw,3rem)] font-light leading-tight">{{ $event['title'] }}</h2>
                                <p class="mt-3 font-serif text-[clamp(1.05rem,1.8vw,1.35rem)] italic text-gold-bright">{{ $event['date'] }}</p>
                                <p class="mt-1 text-[0.95rem] text-on-media/80">{{ $event['venue'] ?? __('ui.tickets_venue_tbc') }}</p>
                            </header>

                            <h3 class="sr-only">{{ __('ui.tickets_choose') }}</h3>
                            <ul class="mt-6 grid gap-5 md:grid-cols-3">
                                @foreach ($categories as $key => [$name, $text])
                                    @php($open = $event['categories'][$key])
                                    <li data-scroll data-delay="{{ number_format($loop->index * 0.12, 2) }}" data-ticket="{{ $key }}" data-available="{{ $open ? 'yes' : 'no' }}" class="flex flex-col border border-outline/40 p-7 text-center">
                                        <h4 class="font-serif text-3xl font-light text-heading">{{ $name }}</h4>
                                        <p class="mt-3 flex-1 leading-relaxed text-ink-muted">{{ $text }}</p>
                                        <p class="mt-5 text-[0.7rem] font-bold uppercase tracking-[0.18em] text-ink-muted">{{ __('ui.tickets_price_tbc') }}</p>
                                        @if ($open)
                                            <p class="mt-3 inline-flex items-center justify-center gap-2 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-accent"><span aria-hidden="true" class="size-2 rounded-full bg-gold"></span>{{ __('ui.events_available') }}</p>
                                            <span aria-disabled="true" role="link" class="mt-5 inline-flex cursor-not-allowed justify-center rounded-sm bg-scrim/40 px-6 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media">{{ __('ui.tickets_buy') }}</span>
                                        @else
                                            <p class="mt-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-ink-muted">{{ __('ui.events_sold_out') }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            <p data-scroll class="mt-5 text-center text-[0.9rem] italic text-ink-muted">{{ __('ui.tickets_soon') }}</p>
                        </article>
                    @endforeach
                </div>
            @endif

            <section aria-labelledby="how-title" class="mx-auto mt-20 max-w-3xl md:mt-28">
                <h2 id="how-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.tickets_how') }}</h2>
                <ol class="mt-10 space-y-5">
                    @foreach ($how as $item)
                        <li data-scroll data-delay="{{ number_format($loop->index * 0.08, 2) }}" class="flex gap-5 text-[1.0625rem] leading-relaxed text-ink">
                            <span aria-hidden="true" class="w-8 flex-none font-serif text-3xl italic leading-none text-accent/80">{{ $loop->iteration }}</span>
                            <p>{{ $item }}</p>
                        </li>
                    @endforeach
                </ol>
                <p data-scroll class="mt-10 text-center"><a href="{{ url("/$locale/rules") }}#tickets" class="inline-flex min-h-11 items-center border-b border-gold pb-0.5 text-[0.95rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.edition_rules') }}</a></p>
            </section>
        </div>
    </div>
</x-page>
