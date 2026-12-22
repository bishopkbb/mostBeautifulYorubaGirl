<x-page :title="__('ui.edition_meta_title')" :description="__('ui.edition_meta_description')" path="/edition">
    <div class="overflow-x-clip px-6 pb-24 pt-32 md:pb-32 md:pt-44">
        <div class="mx-auto max-w-6xl">
            @if ($page === null)
                <div class="mx-auto max-w-xl py-20 text-center">
                    <h1 data-scroll="focus" class="font-serif text-[clamp(2rem,4.6vw,3.5rem)] font-light leading-tight text-heading">{{ __('ui.edition_none_title') }}</h1>
                    <p data-scroll data-delay="0.15" class="mt-6 text-[1.0625rem] leading-relaxed text-ink-muted">{{ __('ui.edition_none_text') }}</p>
                    <a data-scroll data-delay="0.3" href="{{ url('/'.app()->getLocale().'/rules') }}" class="mt-8 inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.edition_rules') }}</a>
                </div>
            @else
                <header class="text-center">
                    <p data-scroll class="text-[0.75rem] font-bold uppercase tracking-[0.28em] text-accent">{{ __('ui.edition_eyebrow') }}</p>
                    <h1 data-scroll="focus" data-delay="0.1" class="mt-4 text-balance font-serif text-[clamp(2.25rem,5.5vw,4.5rem)] font-light leading-tight text-heading">{{ $page['name'] }}</h1>
                    @if ($page['dates'])
                        <p data-scroll data-delay="0.25" class="mt-4 font-serif text-[clamp(1.1rem,2vw,1.5rem)] italic text-ink-muted">{{ $page['dates'] }}</p>
                    @endif
                    <div data-scroll="rule" data-delay="0.35" class="mx-auto mt-8 h-px w-24 bg-gold"></div>
                </header>

                <div class="mt-16 space-y-24 md:mt-24 md:space-y-32">
                    @foreach ($page['stages'] as $index => $stage)
                        <section aria-labelledby="stage-{{ $index }}">
                            <p data-scroll class="text-center text-[0.72rem] font-bold uppercase tracking-[0.24em] text-accent">{{ $stage['kind'] }}</p>
                            <h2 id="stage-{{ $index }}" data-scroll data-delay="0.1" class="mt-3 text-balance text-center font-serif text-[clamp(1.75rem,3.6vw,3rem)] font-light leading-tight text-heading">{{ $stage['name'] }}</h2>

                            @if ($stage['events'] !== [])
                                <ul aria-label="{{ __('ui.edition_events') }}" class="mx-auto mt-8 max-w-2xl divide-y divide-rule border-y border-rule">
                                    @foreach ($stage['events'] as $event)
                                        <li data-scroll class="flex flex-col gap-1 py-4 text-center md:flex-row md:items-baseline md:justify-between md:text-left">
                                            <span class="font-serif text-xl text-heading">{{ $event['name'] }}</span>
                                            <span class="text-[0.95rem] text-ink-muted">{{ $event['when'] }} · {{ $event['venue'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($stage['windows'] !== [])
                                <h3 data-scroll class="mt-12 text-center text-[0.72rem] font-bold uppercase tracking-[0.24em] text-ink-muted">{{ __('ui.edition_windows') }}</h3>
                                <ul class="mt-6 flex flex-wrap justify-center gap-5">
                                    @foreach ($stage['windows'] as $window)
                                        <li data-scroll data-delay="{{ number_format($loop->index * 0.12, 2) }}" data-window-state="{{ $window['state'] }}" class="flex w-full flex-col bg-scrim p-7 text-on-media md:w-[calc((100%-2.5rem)/3)]">
                                            <div class="flex items-start justify-between gap-3">
                                                <h4 class="font-serif text-2xl font-light">{{ $window['kind'] }}</h4>
                                                <span @class([
                                                    'flex-none rounded-full px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.14em]',
                                                    'bg-gold text-on-gold' => $window['state'] === 'open',
                                                    'border border-on-media/60 text-on-media' => $window['state'] === 'scheduled',
                                                    'border-2 border-gold-bright text-gold-bright' => $window['state'] === 'grace',
                                                    'bg-on-media/15 text-on-media' => $window['state'] === 'closed',
                                                ])>{{ $window['badge'] }}</span>
                                            </div>

                                            @if ($window['target'])
                                                <p class="mt-6 text-[0.7rem] font-bold uppercase tracking-[0.22em] text-gold-bright">{{ $window['countdown'] }}</p>
                                                <x-countdown :target="$window['target']" :now="$page['now']" size="compact" reload class="mt-3" />
                                            @elseif ($window['note'])
                                                <p class="mt-6 text-[0.95rem] leading-relaxed text-on-media/85">{{ $window['note'] }}</p>
                                            @endif

                                            <dl class="mt-auto pt-6 text-[0.9rem]">
                                                <div class="flex justify-between gap-3 border-t border-on-media/20 py-2"><dt class="text-on-media/70">{{ __('ui.edition_opens') }}</dt><dd class="text-right">{{ $window['opens'] }}</dd></div>
                                                <div class="flex justify-between gap-3 border-t border-on-media/20 py-2"><dt class="text-on-media/70">{{ __('ui.edition_closes') }}</dt><dd class="text-right">{{ $window['closes'] }}</dd></div>
                                            </dl>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    @endforeach
                </div>

                <p data-scroll class="mt-20 text-center">
                    <a href="{{ url('/'.app()->getLocale().'/rules') }}" class="inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.edition_rules') }}</a>
                </p>
            @endif
        </div>
    </div>
</x-page>
