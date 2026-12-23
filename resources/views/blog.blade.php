@php
    $locale = app()->getLocale();
    $kinds = ['reel' => __('ui.blog_kind_reel'), 'photo' => __('ui.blog_kind_photo'), 'carousel' => __('ui.blog_kind_carousel'), 'post' => __('ui.blog_kind_post')];
    $opens = ['instagram' => __('ui.blog_social_open'), 'facebook' => __('ui.blog_social_open_facebook')];
@endphp
<x-page :title="__('ui.blog_meta_title')" :description="__('ui.blog_meta_description')" path="/blog">
    <x-page-hero :eyebrow="__('ui.blog_eyebrow')" :title="__('ui.blog_title')" :intro="__('ui.blog_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto max-w-6xl">
            @if ($posts === [])
                <div data-scroll class="mx-auto max-w-xl border border-dashed border-ink-muted/60 p-8 text-center md:p-12">
                    <h2 class="font-serif text-[clamp(1.5rem,2.8vw,2.25rem)] font-light leading-tight text-heading">{{ __('ui.blog_empty_title') }}</h2>
                    <p class="mt-4 leading-relaxed text-ink-muted">{{ __('ui.blog_empty_text') }}</p>
                    <a href="{{ url("/$locale/archive") }}" class="mt-8 inline-flex rounded-sm bg-scrim px-7 py-3 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.nav_archive') }}</a>
                </div>
            @else
                <ul class="grid gap-x-6 gap-y-14 md:grid-cols-2">
                    @foreach ($posts as $post)
                        <li data-scroll data-delay="{{ number_format(($loop->index % 2) * 0.12, 2) }}" class="{{ $loop->first ? 'md:col-span-2' : '' }}">
                            <article class="group grid gap-6 {{ $loop->first ? 'md:grid-cols-2 md:items-center md:gap-10' : '' }}">
                                <a href="{{ url("/$locale/blog/{$post['slug']}") }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden bg-scrim">
                                    <img src="{{ asset("images/{$post['image']}-sm.webp") }}" alt="" width="960" height="540" loading="{{ $loop->first ? 'eager' : 'lazy' }}" class="aspect-[16/10] size-full object-cover transition-transform duration-700 group-hover:scale-105">
                                </a>
                                <div @if ($post['english'] && $locale !== 'en') lang="en" @endif>
                                    <p class="text-[0.72rem] font-bold uppercase tracking-[0.2em] text-accent">@if ($loop->first){{ __('ui.blog_latest') }} · @endif<time datetime="{{ $post['iso'] }}">{{ $post['date'] }}</time></p>
                                    <h2 class="mt-3 font-serif {{ $loop->first ? 'text-[clamp(1.75rem,3.2vw,2.75rem)]' : 'text-[clamp(1.4rem,2.2vw,1.9rem)]' }} font-light leading-tight text-heading">
                                        <a href="{{ url("/$locale/blog/{$post['slug']}") }}" class="hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ $post['title'] }}</a>
                                    </h2>
                                    <p class="mt-4 leading-relaxed text-ink-muted">{{ $post['summary'] }}</p>
                                    <p class="mt-5"><a href="{{ url("/$locale/blog/{$post['slug']}") }}" aria-label="{{ __('ui.blog_read') }}: {{ $post['title'] }}" class="inline-flex min-h-11 items-center border-b border-gold pb-0.5 text-[0.95rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.blog_read') }}</a></p>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($social !== [])
                <section aria-labelledby="social-title" class="mt-20 border-t border-outline/40 pt-14 md:mt-28">
                    <h2 id="social-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">#MBYG</h2>
                    <p data-scroll class="mx-auto mt-4 max-w-2xl text-center leading-relaxed text-ink-muted">{{ __('ui.blog_social_intro') }}</p>
                    <ul class="mt-10 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5 lg:grid-cols-4">
                        @foreach ($social as $item)
                            <li data-scroll data-delay="{{ number_format(($loop->index % 4) * 0.08, 2) }}">
                                <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="group relative flex aspect-[4/5] flex-col justify-between overflow-hidden bg-scrim p-5 text-on-media focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">
                                    <span aria-hidden="true" class="pointer-events-none absolute size-40 rounded-full bg-gold/25 blur-2xl transition-all duration-700 group-hover:scale-150 group-hover:bg-gold/40 {{ ['-right-10 -top-10', '-left-12 top-1/4', '-right-14 top-1/2', 'left-1/4 -top-14'][$loop->index % 4] }}"></span>
                                    <span aria-hidden="true" class="pointer-events-none absolute size-44 rounded-full bg-gold-deep/30 blur-3xl transition-all duration-700 group-hover:scale-125 {{ ['-bottom-16 -left-10', '-bottom-12 right-0', '-bottom-20 left-1/3', '-bottom-14 -left-14'][$loop->index % 4] }}"></span>
                                    <span aria-hidden="true" class="pointer-events-none absolute inset-x-5 top-1/2 h-px origin-left scale-x-0 bg-gold/60 transition-transform duration-700 group-hover:scale-x-100"></span>
                                    <span class="relative flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.2em] text-gold-bright"><x-icon :name="$item['platform']" class="size-5" />{{ $kinds[$item['kind']] }}</span>
                                    <span class="relative">
                                        @if ($item['label'])
                                            <span @if ($locale !== 'en') lang="en" @endif class="block font-serif text-[1.2rem] leading-snug md:text-[1.35rem]">{{ $item['label'] }}</span>
                                            <span class="mt-2 block text-[0.8rem] text-on-media/75">{{ $item['by'] }} · <time datetime="{{ $item['iso'] }}">{{ $item['date'] }}</time></span>
                                        @else
                                            <span class="block font-serif text-[1.2rem] leading-snug md:text-[1.35rem]">{{ $item['by'] }}</span>
                                            <span class="mt-1 block text-[0.8rem] text-on-media/75">{{ '@'.$item['account'] }} · <time datetime="{{ $item['iso'] }}">{{ $item['date'] }}</time></span>
                                        @endif
                                        <span class="mt-4 inline-flex border-b border-gold pb-0.5 text-[0.72rem] font-bold uppercase tracking-[0.16em] text-on-media group-hover:text-gold-bright">{{ $opens[$item['platform']] }}<span class="sr-only"> ({{ $item['label'] ?? $item['by'] }}, {{ $item['date'] }}, {{ __('ui.new_tab') }})</span></span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($press !== [])
                <section aria-labelledby="press-title" class="mt-20 border-t border-outline/40 pt-14 md:mt-28">
                    <h2 id="press-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.75rem,3.4vw,2.75rem)] font-light leading-tight text-heading">{{ __('ui.blog_press') }}</h2>
                    <p data-scroll class="mx-auto mt-4 max-w-2xl text-center leading-relaxed text-ink-muted">{{ __('ui.blog_press_intro') }}</p>
                    <ul class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($press as $item)
                            <li data-scroll data-delay="{{ number_format($loop->index * 0.12, 2) }}" class="flex flex-col border border-outline/40 p-7">
                                <p class="text-[0.72rem] font-bold uppercase tracking-[0.2em] text-accent">{{ $item['outlet'] }} · <time datetime="{{ $item['iso'] }}">{{ $item['date'] }}</time></p>
                                <h3 lang="en" class="mt-3 font-serif text-[1.4rem] font-light leading-snug text-heading">{{ $item['headline'] }}</h3>
                                <p lang="en" class="mt-3 flex-1 leading-relaxed text-ink-muted">{{ $item['summary'] }}</p>
                                <p class="mt-5"><a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center border-b border-gold pb-0.5 text-[0.95rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.blog_press_open', ['outlet' => $item['outlet']]) }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</x-page>
