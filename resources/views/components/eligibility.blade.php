<section aria-labelledby="eligibility-title" class="overflow-x-clip px-6 pb-24 pt-8 text-center md:pb-36 md:pt-16">
    <div class="mx-auto max-w-3xl">
        <h2 id="eligibility-title" data-scroll="focus" class="font-serif text-[clamp(2rem,4.6vw,3.75rem)] font-light leading-tight text-heading">{{ __('ui.eligibility_title') }}</h2>
        <div data-scroll="rule" data-delay="0.15" class="mx-auto mt-8 h-px w-24 bg-gold"></div>

        <p data-scroll="glide" data-delay="0.2" class="mx-auto mt-10 max-w-2xl text-balance font-serif text-[clamp(1.2rem,2.2vw,1.65rem)] font-light leading-snug text-ink">{{ __('ui.eligibility_lead') }}</p>
        <p data-scroll="glide-right" data-delay="0.3" class="mx-auto mt-6 max-w-2xl text-balance text-[1.0625rem] leading-[1.75] text-ink-muted">{{ __('ui.eligibility_text') }}</p>
        <p data-scroll data-delay="0.4" class="mx-auto mt-6 max-w-xl text-balance text-[0.9rem] italic text-ink-muted">{{ __('ui.eligibility_note') }}</p>

        <a data-scroll data-delay="0.5" href="{{ url('/'.app()->getLocale().'/rules') }}" class="mt-8 inline-flex rounded-sm bg-scrim px-6 py-2.5 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.eligibility_link') }}</a>
    </div>
</section>
