@props(['eyebrow', 'title', 'intro' => null, 'image' => null])
{{-- The top of an inner page. With a picture it is a dark band with the words low on it; without one it is plain cream. The picture is decoration, so it has no description and the heading says what the page is. --}}
@if ($image)
    <header class="relative isolate flex min-h-[26rem] items-end overflow-hidden bg-scrim text-on-media md:min-h-[34rem]">
        <img
            src="{{ asset('images/'.$image.'.webp') }}"
            srcset="{{ asset('images/'.$image.'-sm.webp') }} 960w, {{ asset('images/'.$image.'.webp') }} 1920w"
            sizes="100vw" alt="" width="1920" height="720"
            class="absolute inset-0 -z-10 size-full object-cover object-top">
        <div class="absolute inset-0 -z-10 bg-linear-to-t from-scrim/90 via-scrim/62 to-scrim/20"></div>
        <div class="mx-auto w-full max-w-4xl px-6 pb-14 pt-36 text-center md:pb-20">
            <p data-scroll class="text-[0.75rem] font-bold uppercase tracking-[0.28em] text-gold-bright">{{ $eyebrow }}</p>
            <h1 data-scroll="focus" data-delay="0.1" class="mt-4 text-balance font-serif text-[clamp(2.25rem,5.5vw,4.5rem)] font-light leading-tight">{{ $title }}</h1>
            @if ($intro)
                <p data-scroll data-delay="0.25" class="mx-auto mt-6 max-w-2xl text-balance text-[1.0625rem] leading-relaxed text-on-media/90 md:text-[1.15rem]">{{ $intro }}</p>
            @endif
        </div>
    </header>
@else
    <header class="px-6 pb-12 pt-32 text-center md:pb-16 md:pt-44">
        <p data-scroll class="text-[0.75rem] font-bold uppercase tracking-[0.28em] text-accent">{{ $eyebrow }}</p>
        <h1 data-scroll="focus" data-delay="0.1" class="mx-auto mt-4 max-w-4xl text-balance font-serif text-[clamp(2.25rem,5.5vw,4.5rem)] font-light leading-tight text-heading">{{ $title }}</h1>
        @if ($intro)
            <p data-scroll data-delay="0.25" class="mx-auto mt-6 max-w-2xl text-balance text-[1.0625rem] leading-relaxed text-ink-muted md:text-[1.15rem]">{{ $intro }}</p>
        @endif
        <div data-scroll="rule" data-delay="0.35" class="mx-auto mt-8 h-px w-24 bg-gold"></div>
    </header>
@endif
