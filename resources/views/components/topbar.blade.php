<div data-topbar class="border-b border-topbar-accent/40 bg-topbar text-sm text-on-topbar">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2">
        <div class="flex items-center gap-3">
            <ul class="flex items-center gap-1" aria-label="{{ __('ui.language') }}">
                @foreach ($languages as $locale => $url)
                    <li>
                        <a
                            href="{{ $url }}"
                            lang="{{ $locale }}"
                            hreflang="{{ $locale }}"
                            @if ($locale === app()->getLocale()) aria-current="true" @endif
                            class="rounded px-2 py-1 font-semibold uppercase tracking-wide hover:bg-topbar-accent/15 focus-visible:outline-2 focus-visible:outline-topbar-focus aria-[current=true]:text-topbar-accent"
                        >{{ $locale }}</a>
                    </li>
                @endforeach
            </ul>
            <x-theme-switch bar />
        </div>

        <ul class="hidden items-center gap-6 md:flex">
            <li>
                <a href="mailto:{{ config('site.contact.email') }}" class="inline-flex items-center gap-2 hover:text-topbar-accent focus-visible:outline-2 focus-visible:outline-topbar-focus">
                    <x-icon name="mail" class="size-4 text-topbar-accent" />
                    {{ config('site.contact.email') }}
                </a>
            </li>
            <li>
                <a href="tel:{{ preg_replace('/[^+\d]/', '', (string) config('site.contact.phone')) }}" class="inline-flex items-center gap-2 hover:text-topbar-accent focus-visible:outline-2 focus-visible:outline-topbar-focus">
                    <x-icon name="phone" class="size-4 text-topbar-accent" />
                    {{ config('site.contact.phone') }}
                </a>
            </li>
        </ul>

        <ul class="flex items-center gap-1">
            @foreach ($socials as $social)
                <li>
                    <a
                        href="{{ $social['url'] }}"
                        rel="noopener noreferrer"
                        target="_blank"
                        aria-label="{{ $social['label'] }}"
                        class="inline-flex size-8 items-center justify-center rounded-full text-topbar-accent hover:bg-topbar-accent/15 focus-visible:outline-2 focus-visible:outline-topbar-focus"
                    >
                        <x-icon :name="$social['icon']" class="size-5" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
