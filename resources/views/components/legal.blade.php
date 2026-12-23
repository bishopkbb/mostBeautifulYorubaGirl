@props(['path', 'title', 'description', 'eyebrow', 'heading', 'intro', 'notice', 'sections', 'pending', 'pendingTitle', 'pendingIntro'])
@php
    $contents = array_merge(array_map(fn (array $section) => $section['title'], $sections), ['tbc' => $pendingTitle]);
@endphp
{{-- A legal page: a notice that it is a draft, the contents on the side, the sections as lists, and what is still to be confirmed. The layout of the Rules page, so the three read alike. --}}
<x-page :title="$title" :description="$description" :path="$path">
    <x-page-hero :eyebrow="$eyebrow" :title="$heading" :intro="$intro" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto max-w-6xl">
            <div data-scroll class="mx-auto mb-14 max-w-3xl border-l-4 border-gold bg-panel/60 p-6 md:p-8">
                <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.legal_draft') }}</p>
                <p class="mt-3 leading-relaxed text-ink">{{ $notice }}</p>
                <p class="mt-3 text-[0.85rem] text-ink-muted">{{ __('ui.legal_updated') }}</p>
            </div>

            <div class="grid gap-12 md:grid-cols-[15rem_1fr] md:gap-16">
                <nav x-data="toc" aria-label="{{ __('ui.rules_toc') }}" class="md:sticky md:top-28 md:self-start">
                    <p class="text-[0.7rem] font-bold uppercase tracking-[0.22em] text-accent">{{ __('ui.rules_toc') }}</p>
                    <ol class="mt-3 border-l border-rule">
                        @foreach ($contents as $id => $label)
                            <li>
                                <a href="#{{ $id }}" class="-ml-px flex min-h-10 items-center border-l-2 border-transparent py-1 pl-4 pr-2 text-[0.92rem] text-ink-muted hover:text-heading focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-[current=true]:border-gold aria-[current=true]:font-bold aria-[current=true]:text-heading">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ol>
                </nav>

                <div class="space-y-14 md:space-y-16">
                    @foreach ($sections as $id => $section)
                        <section id="{{ $id }}" data-toc-section aria-labelledby="{{ $id }}-title" class="scroll-mt-28">
                            <h2 id="{{ $id }}-title" data-scroll class="font-serif text-[clamp(1.6rem,3vw,2.25rem)] font-light leading-tight text-heading"><span aria-hidden="true" class="mr-3 italic text-accent/80">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $section['title'] }}</h2>
                            <div data-scroll="rule" data-delay="0.1" class="mt-4 h-px w-16 bg-gold"></div>
                            <ul class="mt-8 space-y-4">
                                @foreach ($section['items'] as $item)
                                    <li data-scroll data-delay="{{ number_format($loop->index * 0.06, 2) }}" class="flex gap-4 text-[1.0625rem] leading-relaxed text-ink">
                                        <span aria-hidden="true" class="mt-[0.7rem] size-2 flex-none rotate-45 bg-gold"></span>
                                        <p>{{ $item }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach

                    <section id="tbc" data-toc-section aria-labelledby="tbc-title" class="scroll-mt-28">
                        <div data-scroll class="border border-dashed border-ink-muted/60 p-7 md:p-9">
                            <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.rules_tbc') }}</p>
                            <h2 id="tbc-title" class="mt-4 font-serif text-[clamp(1.5rem,2.6vw,2rem)] font-light leading-tight text-heading">{{ $pendingTitle }}</h2>
                            <p class="mt-3 leading-relaxed text-ink-muted">{{ $pendingIntro }}</p>
                            <ul class="mt-6 space-y-3">
                                @foreach ($pending as $item)
                                    <li class="flex gap-4 leading-relaxed text-ink"><span aria-hidden="true" class="mt-[0.65rem] size-2 flex-none rotate-45 border border-ink-muted"></span>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-page>
