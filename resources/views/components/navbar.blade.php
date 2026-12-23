@php
    $link = 'inline-flex items-center gap-1.5 px-4 py-2 text-[0.75rem] font-bold uppercase tracking-[0.12em] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current hover:text-gold';
    $cta = 'rounded-full border px-5 py-2 text-[0.75rem] font-bold uppercase tracking-[0.12em] border-gold text-gold hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current';
    $item = 'block px-4 py-2.5 text-[0.75rem] font-bold uppercase tracking-[0.1em] hover:bg-on-media/10 hover:text-gold focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-media-focus aria-[current=page]:text-gold';
@endphp
<header
    x-data="siteHeader"
    x-bind:data-state="state"
    data-overlay="{{ $overlay ? 'true' : 'false' }}"
    data-state="{{ $overlay ? 'clear' : 'solid' }}"
    class="group/header fixed inset-x-0 top-0 z-40 text-on-media transition-colors duration-300 data-[state=solid]:border-b data-[state=solid]:border-header-line data-[state=solid]:bg-header/90 data-[state=solid]:backdrop-blur-md"
>
    <nav aria-label="{{ __('ui.menu_main') }}" class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-8 px-6">
        <x-brand :href="$home" />

        <ul class="hidden items-center lg:flex">
            @foreach ($items as $entry)
                @if ($entry['children'] === [])
                    <li>
                        <a href="{{ $entry['url'] }}" @if ($entry['current']) aria-current="page" @endif class="{{ $link }} aria-[current=page]:underline aria-[current=page]:decoration-gold aria-[current=page]:decoration-2 aria-[current=page]:underline-offset-8">{{ $entry['label'] }}</a>
                    </li>
                @else
                    <li
                        x-data="dropdown"
                        x-on:pointerenter="show"
                        x-on:pointerleave="hide"
                        x-on:focusout="leave"
                        x-on:keydown.escape="escape"
                        class="relative"
                    >
                        <button
                            type="button"
                            x-on:click="toggle"
                            x-bind:aria-expanded="expanded"
                            aria-expanded="false"
                            aria-haspopup="true"
                            @if ($entry['current']) data-current="true" @endif
                            class="{{ $link }} group data-[current=true]:underline data-[current=true]:decoration-gold data-[current=true]:decoration-2 data-[current=true]:underline-offset-8"
                        >
                            {{ $entry['label'] }}
                            <x-icon name="chevron" class="size-3.5 transition-transform group-aria-expanded:rotate-180" />
                        </button>
                        <div x-show="isOpen" x-cloak class="absolute left-0 top-full w-60 pt-2">
                            <ul class="border-t-2 border-gold bg-header py-2 text-on-media shadow-lg ring-1 ring-header-line">
                                @foreach ($entry['children'] as $child)
                                    <li><a href="{{ $child['url'] }}" @if ($child['current']) aria-current="page" @endif class="{{ $item }}">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>

        <div class="hidden items-center gap-5 lg:flex">
            @foreach ($languages as $locale => $url)
                @continue($locale === app()->getLocale())
                <a
                    href="{{ $url }}"
                    lang="{{ $locale }}"
                    hreflang="{{ $locale }}"
                    class="rounded px-1.5 py-1 text-[0.72rem] font-bold uppercase tracking-[0.12em] opacity-80 hover:opacity-100 focus-visible:outline-2 focus-visible:outline-current"
                >{{ $languageNames[$locale] }}</a>
            @endforeach
            <x-theme-switch bar />
            <a href="{{ $contact }}" @if ($onContact) aria-current="page" @endif class="{{ $cta }} aria-[current=page]:bg-gold aria-[current=page]:text-on-gold">{{ __('ui.nav_contact') }}</a>
        </div>

        <div x-data="mobileMenu" class="lg:hidden">
            <button
                type="button"
                x-on:click="open"
                aria-haspopup="dialog"
                aria-label="{{ __('ui.menu_open') }}"
                class="inline-flex size-11 items-center justify-center rounded-lg border border-current/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current"
            >
                <x-icon name="menu" class="size-6" />
            </button>

            <dialog
                x-ref="panel"
                x-on:click="dismiss"
                aria-label="{{ __('ui.menu_main') }}"
                class="m-0 ml-auto h-dvh max-h-none w-80 max-w-full overflow-y-auto bg-header p-6 text-on-media backdrop:bg-scrim/70"
            >
                <div class="flex items-center justify-between gap-4">
                    <x-brand :href="$home" />
                    <button
                        type="button"
                        x-on:click="close"
                        aria-label="{{ __('ui.menu_close') }}"
                        class="inline-flex size-11 items-center justify-center rounded-lg border border-on-media/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus"
                    >
                        <x-icon name="close" class="size-6" />
                    </button>
                </div>

                <ul class="mt-6 flex flex-col">
                    @foreach ($items as $entry)
                        <li class="border-b border-header-line py-2">
                            @if ($entry['children'] === [])
                                <a href="{{ $entry['url'] }}" @if ($entry['current']) aria-current="page" @endif class="{{ $link }} w-full py-2 aria-[current=page]:text-gold">{{ $entry['label'] }}</a>
                            @else
                                <p class="px-3 pt-2 text-[0.7rem] font-bold uppercase tracking-[0.14em] text-on-media/70">{{ $entry['label'] }}</p>
                                <ul>
                                    @foreach ($entry['children'] as $child)
                                        <li><a href="{{ $child['url'] }}" @if ($child['current']) aria-current="page" @endif class="{{ $link }} w-full py-2 aria-[current=page]:text-gold">{{ $child['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 flex flex-col gap-3">
                    <a href="{{ $login }}" class="{{ $link }} justify-center">{{ __('ui.nav_login') }}</a>
                    <a href="{{ $contact }}" @if ($onContact) aria-current="page" @endif class="rounded-full border border-gold px-5 py-2.5 aria-[current=page]:bg-gold aria-[current=page]:text-on-gold text-center text-[0.75rem] font-bold uppercase tracking-[0.12em] text-gold hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.nav_contact') }}</a>
                </div>

                <div class="mt-6 flex items-center justify-between">
                    <ul class="flex items-center gap-1" aria-label="{{ __('ui.language') }}">
                        @foreach ($languages as $locale => $url)
                            <li>
                                <a
                                    href="{{ $url }}"
                                    lang="{{ $locale }}"
                                    hreflang="{{ $locale }}"
                                    @if ($locale === app()->getLocale()) aria-current="true" @endif
                                    class="rounded px-2 py-1 text-[0.75rem] font-bold uppercase tracking-[0.12em] focus-visible:outline-2 focus-visible:outline-media-focus aria-[current=true]:text-gold aria-[current=true]:underline aria-[current=true]:decoration-gold aria-[current=true]:decoration-2 aria-[current=true]:underline-offset-4"
                                >{{ $languageNames[$locale] }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <x-theme-switch />
                </div>

                <ul class="mt-6 flex items-center gap-1">
                    @foreach ($socials as $social)
                        <li>
                            <a href="{{ $social['url'] }}" rel="noopener noreferrer" target="_blank" aria-label="{{ $social['label'] }}" class="inline-flex size-10 items-center justify-center rounded-full text-gold hover:bg-on-media/10 focus-visible:outline-2 focus-visible:outline-media-focus">
                                <x-icon :name="$social['icon']" class="size-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>

                <ul class="mt-6 space-y-3 text-sm text-on-media/80">
                    <li>
                        <a href="mailto:{{ config('site.contact.email') }}" class="inline-flex items-center gap-2 hover:text-gold focus-visible:outline-2 focus-visible:outline-media-focus">
                            <x-icon name="mail" class="size-4 text-gold" />
                            {{ config('site.contact.email') }}
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ preg_replace('/[^+\d]/', '', (string) config('site.contact.phone')) }}" class="inline-flex items-center gap-2 hover:text-gold focus-visible:outline-2 focus-visible:outline-media-focus">
                            <x-icon name="phone" class="size-4 text-gold" />
                            {{ config('site.contact.phone') }}
                        </a>
                    </li>
                </ul>
            </dialog>
        </div>
    </nav>
</header>
