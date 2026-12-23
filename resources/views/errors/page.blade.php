@php
    $locale = app()->getLocale();
    $links = [
        __('ui.nav_about') => url("/$locale/about"),
        __('ui.nav_archive') => url("/$locale/archive"),
        __('ui.nav_contestants') => url("/$locale/contestants"),
        __('ui.nav_tickets') => url("/$locale/tickets"),
        __('ui.nav_gallery') => url("/$locale/gallery"),
        __('ui.nav_blog') => url("/$locale/blog"),
    ];
    $button = 'inline-flex min-h-12 items-center rounded-sm px-8 py-3 text-[0.75rem] font-bold uppercase tracking-[0.16em] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus';
@endphp
{{-- An error in the style of the site: the menu and the foot, the code as an ornament, the words, the way home and, for a page not found, the pages people look for. It never shows a cause, only a reference to quote. --}}
<x-page :title="$title.' ('.$status.')'" :description="$message" noindex>
    <section class="overflow-x-clip px-6 pb-24 pt-36 text-center md:pb-32 md:pt-48">
        <p aria-hidden="true" class="font-serif text-[clamp(6rem,22vw,14rem)] font-light leading-none text-gold-deep">{{ $status }}</p>
        <h1 class="mt-2 text-balance font-serif text-[clamp(2rem,4.6vw,3.5rem)] font-light leading-tight text-heading">{{ $title }}</h1>
        <div class="mx-auto mt-6 h-px w-24 bg-gold"></div>
        <p class="mx-auto mt-6 max-w-xl text-balance text-[1.0625rem] leading-relaxed text-ink-muted md:text-[1.15rem]">{{ $message }}</p>

        <p class="mt-10 flex flex-wrap justify-center gap-4">
            <a href="{{ url("/$locale") }}" class="{{ $button }} bg-scrim text-on-media hover:bg-gold hover:text-on-gold">{{ __('errors.home') }}</a>
            <a href="{{ url("/$locale/contact") }}" class="{{ $button }} border border-outline text-heading hover:border-gold hover:bg-gold hover:text-on-gold">{{ __('errors.contact') }}</a>
        </p>

        @if ($status === 404)
            <div class="mx-auto mt-16 max-w-2xl">
                <p class="text-[0.72rem] font-bold uppercase tracking-[0.22em] text-accent">{{ __('errors.lost') }}</p>
                <ul class="mt-4 flex flex-wrap justify-center gap-x-8 gap-y-1">
                    @foreach ($links as $name => $address)
                        <li><a href="{{ $address }}" class="inline-flex min-h-11 items-center border-b border-gold text-[1rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ $name }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="mt-16 text-[0.8rem] text-ink-muted">{{ __('errors.reference') }}: <span class="font-mono">{{ $requestId }}</span></p>
    </section>
</x-page>
