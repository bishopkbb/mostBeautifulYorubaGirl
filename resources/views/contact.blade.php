@php
    $locale = app()->getLocale();
    $topics = [
        'general' => __('ui.contact_topic_general'),
        'sponsorship' => __('ui.contact_topic_sponsorship'),
        'services' => __('ui.contact_topic_services'),
        'media' => __('ui.contact_topic_media'),
        'contestants' => __('ui.contact_topic_contestants'),
        'tickets' => __('ui.contact_topic_tickets'),
    ];
    $input = 'mt-2 block w-full rounded-sm border border-ink-muted/60 bg-page px-4 py-3 text-[1rem] text-ink placeholder:text-ink-muted/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-[invalid=true]:border-2 aria-[invalid=true]:border-accent';
    $label = 'block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading';
    $error = 'mt-2 text-[0.9rem] font-bold text-accent';
@endphp
<x-page :title="__('ui.contact_meta_title')" :description="__('ui.contact_meta_description')" path="/contact">
    <x-page-hero :eyebrow="__('ui.contact_eyebrow')" :title="__('ui.contact_title')" :intro="__('ui.contact_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto grid max-w-6xl gap-14 lg:grid-cols-[1fr_1.15fr] lg:gap-20">
            <section aria-labelledby="details-title">
                <h2 id="details-title" data-scroll="focus" class="font-serif text-[clamp(1.6rem,3vw,2.4rem)] font-light leading-tight text-heading">{{ __('ui.contact_details') }}</h2>
                <dl class="mt-8 space-y-7">
                    <div data-scroll class="flex gap-5">
                        <dt class="flex size-12 flex-none items-center justify-center rounded-full bg-panel text-accent"><x-icon name="mail" class="size-5" /><span class="sr-only">{{ __('ui.contact_email') }}</span></dt>
                        <dd class="min-w-0 self-center"><a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center border-b border-gold text-[1.05rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus [overflow-wrap:anywhere]">{{ $email }}</a></dd>
                    </div>
                    <div data-scroll data-delay="0.08" class="flex gap-5">
                        <dt class="flex size-12 flex-none items-center justify-center rounded-full bg-panel text-accent"><x-icon name="phone" class="size-5" /><span class="sr-only">{{ __('ui.contact_phone') }}</span></dt>
                        <dd class="self-center"><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex min-h-11 items-center border-b border-gold text-[1.05rem] font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ $phone }}</a></dd>
                    </div>
                    <div data-scroll data-delay="0.16" class="flex gap-5">
                        <dt class="flex size-12 flex-none items-center justify-center rounded-full bg-panel text-accent"><x-icon name="pin" class="size-5" /><span class="sr-only">{{ __('ui.contact_address') }}</span></dt>
                        <dd class="self-center text-ink-muted">{{ __('ui.contact_address') }}: <span class="rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.contact_tbc') }}</span></dd>
                    </div>
                    <div data-scroll data-delay="0.24" class="flex gap-5">
                        <dt class="flex size-12 flex-none items-center justify-center rounded-full bg-panel text-accent"><x-icon name="clock" class="size-5" /><span class="sr-only">{{ __('ui.contact_hours') }}</span></dt>
                        <dd class="self-center text-ink-muted">{{ __('ui.contact_hours') }}: <span class="rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.contact_tbc') }}</span></dd>
                    </div>
                </dl>

                <div data-scroll class="mt-10">
                    <h3 class="text-[0.72rem] font-bold uppercase tracking-[0.2em] text-accent">{{ __('ui.contact_social') }}</h3>
                    <ul class="mt-4 flex gap-3">
                        @foreach ($socials as $social)
                            <li><a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" class="flex size-12 items-center justify-center rounded-full border border-outline text-heading hover:border-gold hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"><x-icon :name="$social['icon']" class="size-5" /></a></li>
                        @endforeach
                    </ul>
                </div>

                <div data-scroll class="mt-10 flex aspect-[16/10] flex-col items-center justify-center border border-dashed border-ink-muted/60 bg-panel/40 text-center text-ink-muted">
                    <x-icon name="pin" class="size-9 text-accent" />
                    <p class="mt-3 text-[0.8rem] font-bold uppercase tracking-[0.18em]">{{ __('ui.contact_map') }}</p>
                </div>
            </section>

            <section aria-labelledby="form-title">
                <h2 id="form-title" data-scroll="focus" class="font-serif text-[clamp(1.6rem,3vw,2.4rem)] font-light leading-tight text-heading">{{ __('ui.contact_form_title') }}</h2>
                <p data-scroll class="mt-4 leading-relaxed text-ink-muted">{{ __('ui.contact_form_intro') }}</p>

                <form x-data="contactForm" hidden x-bind:hidden="waiting" novalidate x-on:submit="submit" data-mailto="{{ $email }}" class="mt-8 space-y-6">
                    <p role="alert" hidden x-bind:hidden="!invalid" class="border-l-2 border-accent pl-4 text-[0.95rem] font-bold text-accent">{{ __('ui.contact_check') }}</p>

                    <div>
                        <label for="contact-topic" class="{{ $label }}">{{ __('ui.contact_topic') }}</label>
                        <select id="contact-topic" name="topic" class="{{ $input }}">
                            @foreach ($topics as $value => $name)
                                <option value="{{ $value }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="contact-name" class="{{ $label }}">{{ __('ui.contact_name') }}</label>
                        <input id="contact-name" name="name" type="text" autocomplete="name" required maxlength="120" aria-describedby="contact-name-error" class="{{ $input }}">
                        <p id="contact-name-error" data-error="name" data-required="{{ __('ui.contact_err_required') }}" hidden class="{{ $error }}"></p>
                    </div>

                    <div>
                        <label for="contact-email" class="{{ $label }}">{{ __('ui.contact_email_label') }}</label>
                        <input id="contact-email" name="email" type="email" autocomplete="email" required maxlength="190" aria-describedby="contact-email-error" class="{{ $input }}">
                        <p id="contact-email-error" data-error="email" data-required="{{ __('ui.contact_err_required') }}" data-invalid="{{ __('ui.contact_err_invalid') }}" hidden class="{{ $error }}"></p>
                    </div>

                    <div>
                        <label for="contact-message" class="{{ $label }}">{{ __('ui.contact_message') }}</label>
                        <textarea id="contact-message" name="message" rows="6" required maxlength="1500" aria-describedby="contact-message-error" class="{{ $input }}"></textarea>
                        <p id="contact-message-error" data-error="message" data-required="{{ __('ui.contact_err_required') }}" data-short="{{ __('ui.contact_err_short') }}" hidden class="{{ $error }}"></p>
                    </div>

                    <p class="text-[0.9rem] text-ink-muted">{{ __('ui.contact_privacy') }}<br><a href="{{ url("/$locale/privacy") }}" class="inline-flex min-h-11 items-center border-b border-gold font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.contact_privacy_link') }}</a></p>

                    <button type="submit" class="inline-flex min-h-12 items-center rounded-sm bg-scrim px-8 py-3 text-[0.75rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.contact_send') }}</button>

                    <div role="status" class="text-[0.95rem] leading-relaxed text-ink">
                        <p hidden x-bind:hidden="notOpened">{{ __('ui.contact_opened') }} <a x-ref="again" href="mailto:{{ $email }}" class="border-b border-gold font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus">{{ __('ui.contact_again') }}</a>, {{ __('ui.contact_or_write') }}</p>
                    </div>
                    <p class="text-[0.85rem] italic text-ink-muted">{{ __('ui.contact_soon') }}</p>
                </form>
            </section>
        </div>
    </div>
</x-page>
