@if (count($items) > 0)
    <section aria-labelledby="gallery-title" class="overflow-x-clip pb-14 pt-8 md:pb-16 md:pt-16">
        <div class="px-6 text-center">
            <h2 id="gallery-title" data-scroll="focus" class="font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight text-heading">{{ __('ui.gallery_title') }}</h2>
            <p data-scroll data-delay="0.15" class="mx-auto mt-5 max-w-xl text-balance text-[1.0625rem] leading-relaxed text-ink-muted">{{ __('ui.gallery_lead') }}</p>
        </div>

        <div x-data="rail" role="group" aria-label="{{ __('ui.gallery_label') }}" class="relative mt-12 md:mt-16">
            <button type="button" x-on:click="previous" x-bind:disabled="atStart" aria-controls="gallery-track" aria-label="{{ __('ui.gallery_previous') }}" class="absolute left-3 top-1/2 z-10 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full bg-scrim/70 text-on-media backdrop-blur-sm transition hover:bg-scrim focus-visible:outline-2 focus-visible:outline-media-focus disabled:pointer-events-none disabled:opacity-0 md:inline-flex">
                <x-icon name="chevron" class="size-6 rotate-90" />
            </button>

            <div
                id="gallery-track"
                x-ref="track"
                tabindex="0"
                aria-label="{{ __('ui.gallery_label') }}"
                x-on:keydown="key"
                x-on:pointerdown="press"
                x-on:pointermove="drag"
                x-on:pointerup="release"
                x-on:pointerleave="release"
                x-on:click.capture="guard"
                class="flex cursor-grab snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth px-6 pb-2 [scroll-padding-inline:1.5rem] [scrollbar-width:none] focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-focus active:cursor-grabbing motion-reduce:scroll-auto md:gap-6 md:px-[max(1.5rem,calc((100vw-72rem)/2))] md:[scroll-padding-inline:max(1.5rem,calc((100vw-72rem)/2))] [&::-webkit-scrollbar]:hidden">
                @foreach ($items as $item)
                    @php($video = $item['url'] !== null)
                    <a
                        data-scroll
                        href="{{ $video ? $item['url'] : $gallery }}"
                        @if ($video) target="_blank" rel="noopener" @endif
                        draggable="false"
                        class="group relative block h-[22rem] flex-none snap-start overflow-hidden bg-scrim focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus md:h-[28rem] {{ $video ? 'aspect-[16/10]' : 'aspect-[4/5]' }}">
                        <img
                            src="{{ $item['src'] }}"
                            srcset="{{ $item['small'] }} {{ $video ? '480w' : '320w' }}, {{ $item['src'] }} {{ $video ? '960w' : '640w' }}"
                            sizes="(min-width: 768px) {{ $video ? '28rem' : '22rem' }}, 80vw"
                            alt="{{ $item['alt'] }}"
                            width="{{ $video ? 960 : 640 }}" height="{{ $video ? 600 : 800 }}" loading="lazy" draggable="false"
                            class="size-full select-none object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-105 group-focus-visible:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-linear-to-t from-scrim/90 via-scrim/75 to-transparent px-4 pb-4 pt-14 text-on-media">
                            @if ($video)
                                <span class="flex items-center gap-3">
                                    <span class="inline-flex size-10 flex-none items-center justify-center rounded-full bg-on-media text-scrim"><x-icon name="play" class="size-4 translate-x-px" /></span>
                                    <span>
                                        <span class="block text-[0.72rem] font-bold uppercase tracking-[0.18em] text-gold-bright">{{ $item['label'] === 'results' ? __('ui.gallery_video_results') : __('ui.gallery_video') }}</span>
                                        <span class="block text-[0.72rem] text-on-media/80">{{ $item['site'] === 'facebook' ? __('ui.gallery_note_facebook') : __('ui.gallery_video_note') }}</span>
                                    </span>
                                </span>
                            @else
                                <span class="block text-[0.7rem] font-bold uppercase tracking-[0.2em] text-gold-bright">{{ __('ui.gallery_finale', ['year' => $item['year']]) }}</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>

            <button type="button" x-on:click="next" x-bind:disabled="atEnd" aria-controls="gallery-track" aria-label="{{ __('ui.gallery_next') }}" class="absolute right-3 top-1/2 z-10 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full bg-scrim/70 text-on-media backdrop-blur-sm transition hover:bg-scrim focus-visible:outline-2 focus-visible:outline-media-focus disabled:pointer-events-none disabled:opacity-0 md:inline-flex">
                <x-icon name="chevron" class="size-6 -rotate-90" />
            </button>
        </div>

        <p data-scroll class="mt-12 text-center">
            <a href="{{ $gallery }}" class="inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.gallery_all') }}</a>
        </p>
    </section>
@endif
