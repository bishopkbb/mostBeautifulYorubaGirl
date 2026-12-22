<section aria-labelledby="sponsors-title" class="overflow-x-clip px-6 py-20 md:py-28">
    <div class="mx-auto max-w-6xl">
        <h2 id="sponsors-title" data-scroll="focus" class="text-center font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight text-heading">{{ __('ui.sponsors_title') }}</h2>

        @if (count($sponsors) > 0)
            <div x-data="marquee" x-bind:data-paused="paused" data-pause="{{ __('ui.sponsors_pause') }}" data-play="{{ __('ui.sponsors_play') }}" data-scroll data-delay="0.15" class="mt-14 md:mt-20">
                <div class="overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]">
                    <div class="marquee">
                        @foreach ([false, true] as $copy)
                            <ul @if ($copy) data-copy aria-hidden="true" @else aria-label="{{ __('ui.sponsors_list') }}" @endif class="flex shrink-0 items-center gap-6 pr-6 md:gap-10 md:pr-10">
                                @foreach ($sponsors as $sponsor)
                                    <li class="flex h-20 w-44 items-center justify-center">
                                        @if ($sponsor['logo'])
                                            @php($logo = '<img src="'.e($sponsor['logo']).'" alt="'.e($copy ? '' : $sponsor['name']).'" height="56" loading="lazy" class="max-h-14 w-auto max-w-40 object-contain opacity-80 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0">')
                                            @if ($sponsor['url'])
                                                <a href="{{ $sponsor['url'] }}" target="_blank" rel="noopener" @if ($copy) tabindex="-1" @endif class="focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{!! $logo !!}</a>
                                            @else
                                                {!! $logo !!}
                                            @endif
                                        @else
                                            <span class="flex size-full items-center justify-center border border-dashed border-ink-muted/50 px-3 text-center text-[0.65rem] font-bold uppercase tracking-[0.18em] text-ink-muted">{{ __('ui.sponsors_slot') }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>

                <p class="mt-6 text-center">
                    <button type="button" x-on:click="toggle" x-text="label" class="rounded-sm px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-ink-muted hover:text-heading focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus motion-reduce:hidden">{{ __('ui.sponsors_pause') }}</button>
                </p>
            </div>
        @endif

        <div data-scroll class="mx-auto mt-14 max-w-xl border border-outline/30 px-8 py-10 text-center md:mt-20">
            <h3 class="font-serif text-2xl font-light text-heading">{{ __('ui.sponsors_cta_title') }}</h3>
            <p class="mt-3 leading-relaxed text-ink-muted">{{ __('ui.sponsors_cta_text') }}</p>
            <a href="{{ $business }}" class="mt-6 inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.sponsors_cta') }}</a>
        </div>
    </div>
</section>
