<x-page :title="__('ui.gallery_meta_title')" :description="__('ui.gallery_meta_description')" path="/gallery">
    <x-page-hero :eyebrow="__('ui.gallery_title')" :title="__('ui.gallery_page_title')" :intro="__('ui.gallery_page_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto max-w-6xl">
            @if ($videos !== [])
                <section aria-labelledby="videos-title">
                    <h2 id="videos-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.gallery_videos') }}</h2>
                    <ul class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($videos as $video)
                            <li data-scroll data-delay="{{ number_format($loop->index * 0.12, 2) }}">
                                <a href="{{ $video['url'] }}" target="_blank" rel="noopener" class="group relative block aspect-video overflow-hidden bg-scrim focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">
                                    <img src="{{ asset("images/gallery/{$video['image']}-sm.webp") }}" alt="{{ $video['alt'] }}" loading="lazy" class="size-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    <span class="absolute inset-0 flex flex-col items-center justify-end bg-gradient-to-t from-scrim/85 via-scrim/40 to-transparent p-6 text-center text-on-media">
                                        <span class="font-serif text-2xl">{{ $video['results'] ? __('ui.gallery_video_results') : __('ui.gallery_video') }}</span>
                                        <span class="mt-1 text-[0.8rem] text-on-media/80">{{ $video['facebook'] ? __('ui.gallery_note_facebook') : __('ui.gallery_video_note') }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($photos !== [])
                <section aria-labelledby="photos-title" class="{{ $videos !== [] ? 'mt-20 md:mt-28' : '' }}" x-data="gallery" data-summary="{{ __('ui.gallery_showing') }}">
                    <h2 id="photos-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.gallery_photos') }}</h2>

                    <div hidden x-bind:hidden="waiting" class="mt-8 text-center">
                        <div role="group" aria-label="{{ __('ui.gallery_filter') }}" class="flex flex-wrap justify-center gap-3">
                            <button type="button" data-edition-button data-edition="all" aria-pressed="true" x-on:click="choose" class="min-h-11 rounded-sm border border-gold px-6 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading hover:bg-gold hover:text-on-gold aria-pressed:bg-gold aria-pressed:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.gallery_all_editions') }}</button>
                            @foreach ($editions as $year)
                                <button type="button" data-edition-button data-edition="{{ $year }}" aria-pressed="false" x-on:click="choose" class="min-h-11 rounded-sm border border-gold px-6 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading hover:bg-gold hover:text-on-gold aria-pressed:bg-gold aria-pressed:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ $year }}</button>
                            @endforeach
                        </div>
                        <p role="status" x-text="summary" class="mt-4 text-[0.9rem] text-ink-muted"></p>
                    </div>

                    <ul class="mt-10 columns-2 gap-3 md:columns-3 md:gap-4">
                        @foreach ($photos as $photo)
                            <li data-photo data-edition="{{ $photo['edition'] }}" class="mb-3 break-inside-avoid md:mb-4">
                                <a href="{{ $photo['large'] }}" x-on:click="open" data-width="{{ $photo['large_size'][0] }}" data-height="{{ $photo['large_size'][1] }}" data-caption="{{ $photo['caption'] }}" class="block overflow-hidden bg-panel focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
                                    <img src="{{ $photo['small'] }}" alt="{{ $photo['alt'] }}" width="{{ $photo['small_size'][0] }}" height="{{ $photo['small_size'][1] }}" loading="lazy" class="h-auto w-full transition-transform duration-700 hover:scale-105">
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <dialog x-ref="viewer" aria-label="{{ __('ui.gallery_viewer') }}" x-on:keydown="key" x-on:click="outside" x-on:pointerdown="press" x-on:pointerup="release" class="m-auto size-full max-h-none max-w-none bg-transparent p-0 backdrop:bg-scrim/95">
                        <div class="flex h-full flex-col items-center justify-center gap-4 p-4 text-on-media">
                            <img x-ref="big" alt="" class="max-h-[78vh] w-auto max-w-full object-contain">
                            <p class="text-center text-[0.9rem]"><span x-text="caption"></span> · <span x-text="position"></span></p>
                            <div class="flex gap-3">
                                <button type="button" x-on:click="previous" class="min-h-11 rounded-sm border border-gold px-5 text-[0.72rem] font-bold uppercase tracking-[0.16em] hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.gallery_prev_photo') }}</button>
                                <button type="button" x-on:click="next" class="min-h-11 rounded-sm border border-gold px-5 text-[0.72rem] font-bold uppercase tracking-[0.16em] hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.gallery_next_photo') }}</button>
                                <button type="button" x-on:click="close" class="min-h-11 rounded-sm border border-gold px-5 text-[0.72rem] font-bold uppercase tracking-[0.16em] hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.gallery_close') }}</button>
                            </div>
                        </div>
                    </dialog>
                </section>
            @endif
        </div>
    </div>
</x-page>
