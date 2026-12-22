@if (count($quotes) > 0)
    <section aria-labelledby="testimonials-title" class="overflow-x-clip bg-panel px-4 py-20 md:px-6 md:py-28">
        <div class="mx-auto max-w-5xl">
            <h2 id="testimonials-title" data-scroll="focus" class="text-center font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight text-heading">{{ __('ui.testimonials_title') }}</h2>

            <div x-data="carousel" data-scroll data-delay="0.15" role="group" aria-roledescription="carousel" aria-label="{{ __('ui.testimonials_label') }}" class="relative mt-12 md:mt-16">
                <button type="button" x-on:click="previous" aria-controls="testimonial-track" aria-label="{{ __('ui.testimonials_previous') }}" class="absolute left-0 top-1/2 z-10 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full text-heading transition-colors hover:bg-scrim/10 focus-visible:outline-2 focus-visible:outline-focus md:inline-flex">
                    <x-icon name="chevron" class="size-7 rotate-90" />
                </button>

                <div id="testimonial-track" x-ref="track" tabindex="0" x-on:keydown="key" aria-label="{{ __('ui.testimonials_label') }}" class="flex snap-x snap-mandatory overflow-x-auto scroll-smooth [scrollbar-width:none] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus motion-reduce:scroll-auto md:mx-16 [&::-webkit-scrollbar]:hidden">
                    @foreach ($quotes as $number => $item)
                        <figure role="group" aria-roledescription="slide" aria-label="{{ __('ui.testimonials_slide', ['number' => $number + 1, 'total' => count($quotes)]) }}" class="flex w-full flex-none snap-center flex-col items-center gap-8 px-4 py-2 md:flex-row md:gap-14 md:px-10">
                            <div class="flex size-36 flex-none items-center justify-center rounded-full bg-scrim text-gold-bright md:size-52">
                                <x-icon name="crown" class="size-14 md:size-20" />
                            </div>
                            <div class="text-center md:text-left">
                                <p aria-hidden="true" class="font-serif text-7xl leading-none text-gold md:text-8xl">&ldquo;</p>
                                <blockquote class="-mt-4 font-serif text-[clamp(1.15rem,2vw,1.5rem)] italic leading-relaxed text-ink md:-mt-6">{{ $item['quote'] }}</blockquote>
                                <figcaption class="mt-5 text-[0.75rem] font-bold uppercase tracking-[0.18em] text-ink-muted">
                                    {{ $item['role'] }}@if ($item['sample'])<span class="font-normal normal-case tracking-normal"> · {{ __('ui.testimonials_sample') }}</span>@endif
                                </figcaption>
                            </div>
                        </figure>
                    @endforeach
                </div>

                <button type="button" x-on:click="next" aria-controls="testimonial-track" aria-label="{{ __('ui.testimonials_next') }}" class="absolute right-0 top-1/2 z-10 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full text-heading transition-colors hover:bg-scrim/10 focus-visible:outline-2 focus-visible:outline-focus md:inline-flex">
                    <x-icon name="chevron" class="size-7 -rotate-90" />
                </button>

                <div x-ref="dots" class="mt-8 flex items-center justify-center gap-1">
                    @foreach ($quotes as $number => $item)
                        <button type="button" data-position="{{ $number }}" x-on:click="jump" aria-label="{{ __('ui.testimonials_show', ['number' => $number + 1]) }}" class="group/dot inline-flex size-8 items-center justify-center focus-visible:outline-2 focus-visible:outline-focus">
                            <span class="block size-2.5 rounded-full bg-heading/35 transition-all duration-300 group-hover/dot:bg-heading/70 group-aria-[current]/dot:w-7 group-aria-[current]/dot:bg-heading"></span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
