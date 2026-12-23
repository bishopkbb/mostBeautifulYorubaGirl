@php
    $locale = app()->getLocale();
    $bullets = [
        'who' => ['title' => __('ui.rules_s1_title'), 'items' => [__('ui.rules_s1_1'), __('ui.rules_s1_2'), __('ui.rules_s1_3'), __('ui.rules_s1_4'), __('ui.rules_s1_5'), __('ui.rules_s1_6'), __('ui.rules_s1_7')]],
        'register' => ['title' => __('ui.rules_s2_title'), 'steps' => [__('ui.rules_s2_1'), __('ui.rules_s2_2'), __('ui.rules_s2_3'), __('ui.rules_s2_4'), __('ui.rules_s2_5')]],
        'number' => ['title' => __('ui.rules_s3_title'), 'items' => [__('ui.rules_s3_1'), __('ui.rules_s3_2'), __('ui.rules_s3_3')]],
        'stages' => ['title' => __('ui.rules_s4_title'), 'text' => __('ui.rules_s4_1'), 'link' => [url("/$locale/edition"), __('ui.rules_s4_link')]],
        'voting' => ['title' => __('ui.rules_s5_title'), 'items' => [__('ui.rules_s5_1'), __('ui.rules_s5_2'), __('ui.rules_s5_3'), __('ui.rules_s5_4'), __('ui.rules_s5_5'), __('ui.rules_s5_6')]],
        'tickets' => ['title' => __('ui.rules_s6_title'), 'items' => [__('ui.rules_s6_1'), __('ui.rules_s6_2'), __('ui.rules_s6_3')]],
        'windows' => ['title' => __('ui.rules_s7_title'), 'items' => [__('ui.rules_s7_1'), __('ui.rules_s7_2'), __('ui.rules_s7_3')]],
        'information' => ['title' => __('ui.rules_s8_title'), 'items' => [__('ui.rules_s8_1'), __('ui.rules_s8_2')], 'link' => [url("/$locale/privacy"), __('ui.rules_s8_link')]],
    ];
    $pending = [__('ui.rules_s9_1'), __('ui.rules_s9_2'), __('ui.rules_s9_3'), __('ui.rules_s9_4'), __('ui.rules_s9_5')];
    $contents = array_merge(array_map(fn (array $section) => $section['title'], $bullets), ['tbc' => __('ui.rules_s9_title')]);
@endphp
<x-page :title="__('ui.rules_meta_title')" :description="__('ui.rules_meta_description')" path="/rules">
    <x-page-hero :eyebrow="__('ui.rules_eyebrow')" :title="__('ui.rules_title')" :intro="__('ui.rules_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto grid max-w-6xl gap-12 md:grid-cols-[15rem_1fr] md:gap-16">
            <nav x-data="toc" aria-label="{{ __('ui.rules_toc') }}" class="md:sticky md:top-28 md:self-start">
                <p class="text-[0.7rem] font-bold uppercase tracking-[0.22em] text-accent">{{ __('ui.rules_toc') }}</p>
                <ol class="mt-3 border-l border-rule">
                    @foreach ($contents as $id => $title)
                        <li>
                            <a href="#{{ $id }}" class="-ml-px flex min-h-10 items-center border-l-2 border-transparent py-1 pl-4 pr-2 text-[0.92rem] text-ink-muted hover:text-heading focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-[current]:border-gold aria-[current]:font-bold aria-[current]:text-heading">{{ $title }}</a>
                        </li>
                    @endforeach
                </ol>
            </nav>

            <div class="space-y-14 md:space-y-16">
                @foreach ($bullets as $id => $section)
                    <section id="{{ $id }}" data-toc-section aria-labelledby="{{ $id }}-title" class="scroll-mt-28">
                        <h2 id="{{ $id }}-title" data-scroll class="font-serif text-[clamp(1.6rem,3vw,2.25rem)] font-light leading-tight text-heading"><span aria-hidden="true" class="mr-3 italic text-accent/80">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $section['title'] }}</h2>
                        <div data-scroll="rule" data-delay="0.1" class="mt-4 h-px w-16 bg-gold"></div>

                        @isset($section['steps'])
                            <ol class="mt-8 space-y-5">
                                @foreach ($section['steps'] as $step)
                                    <li data-scroll data-delay="{{ number_format($loop->index * 0.08, 2) }}" class="flex gap-5 text-[1.0625rem] leading-relaxed text-ink">
                                        <span aria-hidden="true" class="w-8 flex-none font-serif text-3xl italic leading-none text-accent/80">{{ $loop->iteration }}</span>
                                        <p>{{ $step }}</p>
                                    </li>
                                @endforeach
                            </ol>
                        @endisset

                        @isset($section['items'])
                            <ul class="mt-8 space-y-4">
                                @foreach ($section['items'] as $item)
                                    <li data-scroll data-delay="{{ number_format($loop->index * 0.08, 2) }}" class="flex gap-4 text-[1.0625rem] leading-relaxed text-ink">
                                        <span aria-hidden="true" class="mt-[0.7rem] size-2 flex-none rotate-45 bg-gold"></span>
                                        <p>{{ $item }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endisset

                        @isset($section['text'])
                            <p data-scroll class="mt-8 text-[1.0625rem] leading-relaxed text-ink">{{ $section['text'] }}</p>
                        @endisset

                        @isset($section['link'])
                            <p data-scroll class="mt-6"><a href="{{ $section['link'][0] }}" class="inline-flex min-h-11 items-center border-b border-gold pb-0.5 text-[0.95rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ $section['link'][1] }}</a></p>
                        @endisset
                    </section>
                @endforeach

                <section id="tbc" data-toc-section aria-labelledby="tbc-title" class="scroll-mt-28">
                    <div data-scroll class="border border-dashed border-ink-muted/60 p-7 md:p-9">
                        <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.rules_tbc') }}</p>
                        <h2 id="tbc-title" class="mt-4 font-serif text-[clamp(1.5rem,2.6vw,2rem)] font-light leading-tight text-heading">{{ __('ui.rules_s9_title') }}</h2>
                        <p class="mt-3 leading-relaxed text-ink-muted">{{ __('ui.rules_s9_intro') }}</p>
                        <ul class="mt-6 space-y-3">
                            @foreach ($pending as $item)
                                <li class="flex gap-4 leading-relaxed text-ink"><span aria-hidden="true" class="mt-[0.65rem] size-2 flex-none rotate-45 border border-ink-muted"></span>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <p data-scroll class="pt-4">
                    <a href="{{ url("/$locale/terms") }}" class="inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.rules_terms') }}</a>
                </p>
            </div>
        </div>
    </div>
</x-page>
