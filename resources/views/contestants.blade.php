@php
    $locale = app()->getLocale();
    $anySample = collect($contestants)->contains(fn (array $card) => $card['sample']);
@endphp
<x-page :title="__('ui.contestants_meta_title')" :description="__('ui.contestants_meta_description')" path="/contestants">
    <x-page-hero :eyebrow="__('ui.contestants_page_eyebrow')" :title="__('ui.contestants_page_title')" :intro="__('ui.contestants_page_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto max-w-6xl">
            @if ($contestants === [])
                <div data-scroll class="mx-auto max-w-xl border border-dashed border-ink-muted/60 p-8 text-center md:p-12">
                    <h2 class="font-serif text-[clamp(1.5rem,2.8vw,2.25rem)] font-light leading-tight text-heading">{{ __('ui.contestants_empty_title') }}</h2>
                    <p class="mt-4 leading-relaxed text-ink-muted">{{ __('ui.contestants_empty_text') }}</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <a href="{{ url("/$locale/edition") }}" class="inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.nav_edition') }}</a>
                        <a href="{{ url("/$locale/rules") }}" class="inline-flex rounded-sm border border-outline px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.edition_rules') }}</a>
                    </div>
                </div>
            @else
                <div x-data="contestantFilter" data-summary="{{ __('ui.contestants_showing', ['shown' => ':shown', 'total' => ':total']) }}">
                    <div x-show="ready" x-cloak role="group" aria-label="{{ __('ui.contestants_filter') }}" class="flex flex-wrap justify-center gap-2 md:gap-3">
                        <button type="button" x-on:click="choose" data-state-button data-state="all" aria-pressed="true" class="min-h-11 rounded-full border border-outline px-5 py-2 text-[0.8rem] font-bold uppercase tracking-[0.12em] text-heading transition-colors hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-pressed:bg-scrim aria-pressed:text-on-media">{{ __('ui.contestants_all_states') }}</button>
                        @foreach ($states as $key => $name)
                            <button type="button" x-on:click="choose" data-state-button data-state="{{ $key }}" aria-pressed="false" class="min-h-11 rounded-full border border-outline px-5 py-2 text-[0.8rem] font-bold uppercase tracking-[0.12em] text-heading transition-colors hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-pressed:bg-scrim aria-pressed:text-on-media">{{ $name }}</button>
                        @endforeach
                    </div>

                    <p x-show="ready" x-cloak x-text="summary" role="status" class="mt-6 text-center text-[0.9rem] text-ink-muted"></p>

                    <ul class="mt-10 flex flex-wrap justify-center gap-4 md:mt-14 md:gap-6">
                        @foreach ($contestants as $card)
                            <li data-contestant data-state="{{ $card['state'] }}" class="w-[calc(50%-0.5rem)] md:w-[calc(33.333%-1rem)] lg:w-[calc(25%-1.125rem)]" data-scroll data-delay="{{ number_format(($loop->index % 4) * 0.1, 2) }}">
                                <div class="group relative aspect-[3/4] overflow-hidden bg-scrim">
                                    <img
                                        src="{{ asset('images/'.$card['image'].'.webp') }}"
                                        srcset="{{ asset('images/'.$card['image'].'-sm.webp') }} 300w, {{ asset('images/'.$card['image'].'.webp') }} 600w"
                                        sizes="(min-width: 1024px) 22vw, (min-width: 768px) 30vw, 46vw"
                                        alt="{{ $card['alt'] }}" width="600" height="800" loading="lazy"
                                        class="size-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-105">
                                    <p class="absolute inset-x-0 bottom-0 bg-linear-to-t from-scrim/90 via-scrim/75 to-transparent px-4 pb-4 pt-14 text-on-media">
                                        <span class="block text-[0.7rem] font-bold uppercase tracking-[0.22em] text-gold-bright">{{ $card['code'] }}</span>
                                        <span class="mt-1 block font-serif text-2xl italic">{{ $card['state_name'] }}</span>
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($anySample)
                    <p data-scroll class="mx-auto mt-12 max-w-2xl border border-dashed border-ink-muted/60 p-5 text-center text-[0.95rem] leading-relaxed text-ink-muted">{{ __('ui.contestants_sample_note') }}</p>
                @endif
            @endif
        </div>
    </div>
</x-page>
