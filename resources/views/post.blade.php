@php($locale = app()->getLocale())
<x-page :title="$post['title'].' | '.__('ui.blog_eyebrow')" :description="$post['summary']" :path="'/blog/'.$post['slug']">
    <article @if ($post['english'] && $locale !== 'en') lang="en" @endif>
        <x-page-hero :eyebrow="$post['date']" :title="$post['title']" :intro="$post['summary']" :image="$post['image']" />

        <div class="overflow-x-clip px-6 pb-20 pt-14 md:pb-28 md:pt-20">
            <div class="mx-auto max-w-2xl">
                @if ($post['english'] && $locale !== 'en')
                    <p lang="{{ $locale }}" class="mb-8 border-l-2 border-gold pl-4 text-[0.95rem] italic text-ink-muted">{{ __('ui.blog_in_english') }}</p>
                @endif
                <div class="space-y-6 text-[1.0625rem] leading-[1.85] text-ink md:text-[1.125rem]">
                    @foreach ($post['body'] as $paragraph)
                        <p data-scroll data-delay="0.05">{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if ($post['video'] || $post['source'])
                    <p class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-[0.95rem]">
                        @if ($post['video'])
                            <a href="{{ $post['video'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center border-b border-gold pb-0.5 font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.blog_video') }}<span class="sr-only"> ({{ __('ui.gallery_note_facebook') }})</span></a>
                        @endif
                        @if ($post['source'])
                            <span class="inline-flex min-h-11 items-center text-ink-muted">{{ __('ui.blog_source') }}:&nbsp;<a href="{{ $post['source']['url'] }}" target="_blank" rel="noopener" class="border-b border-gold pb-0.5 font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ $post['source']['label'] }}</a></span>
                        @endif
                    </p>
                @endif
            </div>

            @if ($post['photos'] !== [])
                <ul class="mx-auto mt-16 grid max-w-5xl grid-cols-2 gap-3 md:mt-20 md:grid-cols-4 md:gap-4">
                    @foreach ($post['photos'] as $photo)
                        <li data-scroll data-delay="{{ number_format($loop->index * 0.1, 2) }}" class="overflow-hidden bg-panel">
                            <img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" @if ($photo['english'] && $locale !== 'en') lang="en" @endif width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" loading="lazy" class="h-auto w-full object-cover">
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($more !== [])
                <section aria-labelledby="more-title" class="mx-auto mt-20 max-w-6xl border-t border-outline/40 pt-14 md:mt-28">
                    <h2 id="more-title" data-scroll="focus" class="text-center font-serif text-[clamp(1.5rem,3vw,2.25rem)] font-light text-heading">{{ __('ui.blog_more') }}</h2>
                    <ul class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($more as $other)
                            <li data-scroll class="border border-outline/40 p-6">
                                <p class="text-[0.72rem] font-bold uppercase tracking-[0.2em] text-accent"><time datetime="{{ $other['iso'] }}">{{ $other['date'] }}</time></p>
                                <h3 class="mt-2 font-serif text-2xl font-light leading-tight text-heading"><a href="{{ url("/$locale/blog/{$other['slug']}") }}" class="hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ $other['title'] }}</a></h3>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <p class="mt-14 text-center"><a href="{{ url("/$locale/blog") }}" class="inline-flex min-h-11 items-center border-b border-gold pb-0.5 text-[0.95rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.blog_back') }}</a></p>
        </div>
    </article>
</x-page>
