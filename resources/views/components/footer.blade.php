<footer class="overflow-x-clip border-t-2 border-gold bg-scrim px-6 pb-8 pt-14 text-on-media md:pt-16">
    <div class="mx-auto max-w-6xl">
        <div class="grid gap-12 lg:grid-cols-[1.2fr_2fr]">
            <div>
                <x-brand :href="$home" />
                <p class="mt-5 max-w-xs font-serif text-lg italic leading-relaxed text-on-media/85">{{ __('ui.footer_tagline') }}</p>

                <p class="mt-8 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-gold-bright">{{ __('ui.footer_follow') }}</p>
                <ul class="mt-3 flex items-center gap-2">
                    @foreach ($socials as $social)
                        <li>
                            <a href="{{ $social['url'] }}" rel="noopener noreferrer" target="_blank" aria-label="{{ $social['label'] }}" class="inline-flex size-11 items-center justify-center rounded-full border border-on-media/30 text-gold-bright transition hover:border-gold-bright hover:bg-on-media/10 focus-visible:outline-2 focus-visible:outline-media-focus">
                                <x-icon :name="$social['icon']" class="size-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ $apply }}" class="mt-8 inline-flex rounded-full border border-gold px-6 py-2.5 text-[0.72rem] font-bold uppercase tracking-[0.14em] text-gold-bright hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.footer_apply') }}</a>
            </div>

            <nav aria-label="{{ __('ui.footer_menu') }}" class="grid grid-cols-2 gap-x-8 gap-y-10 md:grid-cols-4">
                @foreach ($groups as $group)
                    <div>
                        <h2 class="text-[0.7rem] font-bold uppercase tracking-[0.2em] text-gold-bright">{{ $group['label'] }}</h2>
                        <ul class="mt-3 text-[0.95rem]">
                            @foreach ($group['links'] as $link)
                                <li><a href="{{ $link['url'] }}" class="inline-flex min-h-10 items-center text-on-media/85 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div>
                    <h2 class="text-[0.7rem] font-bold uppercase tracking-[0.2em] text-gold-bright">{{ __('ui.footer_more') }}</h2>
                    <ul class="mt-3 text-[0.95rem]">
                        @foreach ($more as $link)
                            <li><a href="{{ $link['url'] }}" class="inline-flex min-h-10 items-center text-on-media/85 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ $link['label'] }}</a></li>
                        @endforeach
                        <li><a href="{{ $login }}" class="inline-flex min-h-10 items-center text-on-media/85 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.nav_login') }}</a></li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="mt-12 flex flex-col gap-1 border-t border-on-media/20 pt-8 text-[0.95rem] sm:flex-row sm:flex-wrap sm:items-center sm:gap-x-10">
            <h2 class="sr-only">{{ __('ui.footer_contact') }}</h2>
            <a href="mailto:{{ $email }}" class="inline-flex min-h-11 max-w-full items-center gap-2 text-on-media/85 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">
                <x-icon name="mail" class="size-4 flex-none text-gold-bright" /><span class="min-w-0 max-[359px]:text-[0.8rem] [overflow-wrap:anywhere]">{{ $email }}</span>
            </a>
            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex min-h-11 items-center gap-2 text-on-media/85 hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">
                <x-icon name="phone" class="size-4 text-gold-bright" />{{ $phone }}
            </a>
        </div>

        <div class="mt-8 flex flex-col gap-5 text-[0.8rem] text-on-media/70 md:flex-row md:items-center md:justify-between">
            <p>{{ __('ui.footer_rights', ['year' => $year]) }}</p>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                <ul class="flex items-center gap-5" aria-label="{{ __('ui.footer_legal') }}">
                    <li><a href="{{ $privacy }}" @if (request()->routeIs('privacy')) aria-current="page" @endif class="inline-flex min-h-10 items-center aria-[current=page]:font-bold aria-[current=page]:text-gold-bright hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.footer_privacy') }}</a></li>
                    <li><a href="{{ $terms }}" @if (request()->routeIs('terms')) aria-current="page" @endif class="inline-flex min-h-10 items-center aria-[current=page]:font-bold aria-[current=page]:text-gold-bright hover:text-gold-bright focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.footer_terms') }}</a></li>
                </ul>
                <ul class="flex items-center gap-1" aria-label="{{ __('ui.language') }}">
                    @foreach ($languages as $locale => $url)
                        <li>
                            <a href="{{ $url }}" lang="{{ $locale }}" hreflang="{{ $locale }}" @if ($locale === app()->getLocale()) aria-current="true" @endif class="inline-flex min-h-10 items-center rounded px-2 font-bold uppercase tracking-[0.12em] focus-visible:outline-2 focus-visible:outline-media-focus aria-[current=true]:text-gold-bright aria-[current=true]:underline aria-[current=true]:decoration-2 aria-[current=true]:underline-offset-4">{{ $languageNames[$locale] }}</a>
                        </li>
                    @endforeach
                </ul>
                <x-theme-switch bar />
            </div>
        </div>
    </div>
</footer>
