@php
    $locale = app()->getLocale();
    $ordinals = [6 => __('ui.archive_edition_6'), 5 => __('ui.archive_edition_5'), 4 => __('ui.archive_edition_4'), 3 => __('ui.archive_edition_3'), 2 => __('ui.archive_edition_2'), 1 => __('ui.archive_edition_1')];
@endphp
<x-page :title="__('ui.archive_meta_title')" :description="__('ui.archive_meta_description')" path="/archive">
    <x-page-hero :eyebrow="__('ui.nav_archive')" :title="__('ui.archive_title')" :intro="__('ui.archive_intro')" image="page-archive" />

    <div class="overflow-x-clip py-20 md:py-32">
        <div class="space-y-24 md:space-y-36">
            @foreach ($editions as $edition)
                <section aria-labelledby="edition-{{ $edition['year'] }}">
                    <div class="grid md:min-h-[32.5rem] md:grid-cols-[55fr_45fr]">
                        <div data-scroll="{{ $loop->odd ? 'glide' : 'glide-right' }}" @class(['aspect-[5/4] overflow-hidden md:aspect-auto', 'md:order-2' => $loop->even])>
                            <img
                                data-scroll="zoom"
                                src="{{ asset('images/'.$edition['image'].'.webp') }}"
                                srcset="{{ asset('images/'.$edition['image'].'-sm.webp') }} 500w, {{ asset('images/'.$edition['image'].'.webp') }} 1000w"
                                sizes="(min-width: 768px) 55vw, 100vw"
                                alt="{{ $edition['alt'] }}" width="1000" height="800" loading="lazy"
                                class="size-full object-cover">
                        </div>

                        <div class="flex items-center bg-panel px-6 py-14 md:px-14">
                            <div class="w-full max-w-md">
                                <p data-scroll aria-hidden="true" class="font-serif text-7xl italic leading-none text-accent/80 md:text-8xl">{{ $edition['year'] }}</p>
                                <p data-scroll data-delay="0.08" class="mt-4 text-[0.72rem] font-bold uppercase tracking-[0.24em] text-accent">{{ $ordinals[$edition['number']] ?? __('ui.archive_edition_n', ['number' => $edition['number']]) }}</p>
                                <h2 id="edition-{{ $edition['year'] }}" data-scroll data-delay="0.15" class="mt-2 font-serif text-[clamp(1.75rem,3.2vw,2.5rem)] font-light leading-tight text-heading">{{ __('ui.gallery_finale', ['year' => $edition['year']]) }}</h2>

                                @if ($edition['finale'])
                                    <p data-scroll data-delay="0.2" class="mt-2 text-[0.95rem] text-ink-muted">{{ $edition['finale'] }}</p>
                                @endif

                                <dl data-scroll data-delay="0.25" class="mt-7 border-t border-ink-muted/30 pt-5">
                                    <dt class="text-[0.7rem] font-bold uppercase tracking-[0.2em] text-ink-muted">{{ __('ui.archive_crown') }}</dt>
                                    <dd class="mt-2 text-[1.0625rem] leading-relaxed text-ink">
                                        @if ($edition['queen'])
                                            <span class="block font-serif text-2xl italic leading-snug text-heading">{{ $edition['queen']['name'] }}</span>
                                            @if ($edition['queen']['title'] !== '')<span class="block text-[0.85rem] text-ink-muted">{{ $edition['queen']['title'] }}</span>@endif
                                        @else
                                            {{ __('ui.archive_winner_tbc') }}
                                        @endif
                                    </dd>

                                    @if ($edition['queen'])
                                        @foreach ([['first', __('ui.archive_first')], ['second', __('ui.archive_second')]] as [$place, $label])
                                            @if ($edition[$place])
                                                <dt class="mt-5 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-ink-muted">{{ $label }}</dt>
                                                <dd class="mt-1 text-[1.0625rem] leading-relaxed text-ink">
                                                    <span class="block font-serif text-xl text-heading">{{ $edition[$place]['name'] }}</span>
                                                    @if ($edition[$place]['title'] !== '')<span class="block text-[0.85rem] text-ink-muted">{{ $edition[$place]['title'] }}</span>@endif
                                                </dd>
                                            @endif
                                        @endforeach
                                        @if (! $edition['first'] || ! $edition['second'])
                                            <dd class="mt-5 text-[0.9rem] italic text-ink-muted">{{ __('ui.archive_runners_tbc') }}</dd>
                                        @endif
                                        @if ($edition['others'] !== [])
                                            <dt class="mt-5 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-ink-muted">{{ __('ui.archive_also') }}</dt>
                                            @foreach ($edition['others'] as $other)
                                                <dd class="mt-1 flex flex-wrap justify-between gap-x-4 text-[0.95rem] leading-relaxed text-ink"><span class="text-ink-muted">{{ $other['title'] }}</span><span class="font-serif text-heading">{{ $other['name'] }}</span></dd>
                                            @endforeach
                                        @endif
                                    @endif
                                </dl>

                                <div data-scroll data-delay="0.35" class="mt-8 flex flex-wrap gap-3">
                                    <a href="{{ url("/$locale/gallery") }}" class="inline-flex rounded-sm bg-scrim px-6 py-3 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.archive_see') }}</a>
                                    @if ($edition['video'])
                                        <a href="{{ $edition['video'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-sm border border-outline px-6 py-3 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-heading hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"><x-icon name="play" class="size-3.5" />{{ __('ui.archive_watch') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($edition['strip'] !== [])
                        <div class="mx-auto mt-6 max-w-6xl px-6 md:mt-8">
                            <h3 class="sr-only">{{ __('ui.archive_photos') }}</h3>
                            <ul class="grid grid-cols-4 gap-2 md:gap-4">
                                @foreach ($edition['strip'] as $photo)
                                    <li data-scroll data-delay="{{ number_format($loop->index * 0.08, 2) }}">
                                        <a href="{{ url("/$locale/gallery") }}" class="group block aspect-[4/5] overflow-hidden bg-scrim focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
                                            <img src="{{ asset('images/gallery/'.$photo['file'].'-sm.webp') }}" alt="{{ $photo['alt'] }}" width="320" height="400" loading="lazy" class="size-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-105">
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @endforeach

            <section aria-labelledby="earlier-title" class="px-6">
                <div class="mx-auto max-w-6xl">
                    <h2 id="earlier-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.archive_earlier_title') }}</h2>
                    <p data-scroll data-delay="0.1" class="mx-auto mt-4 max-w-xl text-center leading-relaxed text-ink-muted">{{ __('ui.archive_earlier_text') }}</p>

                    @if ($pending !== [])
                        <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($pending as $card)
                                <li data-scroll data-delay="{{ number_format($loop->index * 0.1, 2) }}" class="flex flex-col items-center border border-dashed border-ink-muted/60 px-6 py-10 text-center">
                                    <span class="flex size-16 items-center justify-center rounded-full bg-panel text-accent"><x-icon name="crown" class="size-8" /></span>
                                    <h3 class="mt-5 font-serif text-2xl font-light text-heading">{{ $ordinals[$card['number']] ?? __('ui.archive_edition_n', ['number' => $card['number']]) }}</h3>
                                    <p class="mt-2 text-[0.7rem] font-bold uppercase tracking-[0.18em] text-ink-muted">{{ $card['year'] ?? __('ui.archive_year_tbc') }}</p>
                                    <p class="mt-4 text-[0.95rem] leading-relaxed text-ink">{{ __('ui.archive_soon') }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <p data-scroll class="mt-12 text-center">
                        <a href="{{ url("/$locale/contact") }}" class="inline-flex rounded-sm border border-outline px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.nav_contact') }}</a>
                    </p>
                </div>
            </section>
        </div>
    </div>
</x-page>
