@php
    $locale = app()->getLocale();
    $states = ['lag' => __('ui.state_lag'), 'ogu' => __('ui.state_ogu'), 'oyo' => __('ui.state_oyo'), 'osu' => __('ui.state_osu'), 'ond' => __('ui.state_ond'), 'eki' => __('ui.state_eki'), 'kwa' => __('ui.state_kwa'), 'kog' => __('ui.state_kog'), 'other' => __('ui.state_other')];
    $documents = ['nin' => __('ui.apply_id_nin'), 'passport' => __('ui.apply_id_passport'), 'licence' => __('ui.apply_id_licence'), 'voter' => __('ui.apply_id_voter'), 'other' => __('ui.apply_id_other')];
    $declarations = ['d1' => __('ui.apply_d1'), 'd2' => __('ui.apply_d2'), 'd3' => __('ui.apply_d3')];
    $ready = [__('ui.apply_ready_1'), __('ui.apply_ready_2'), __('ui.apply_ready_3'), __('ui.apply_ready_4')];
    $eligible = [__('ui.rules_s1_1'), __('ui.rules_s1_2'), __('ui.rules_s1_5'), __('ui.rules_s1_6'), __('ui.rules_s1_7')];
    $input = 'mt-2 block w-full rounded-sm border border-ink-muted/60 bg-page px-4 py-3 text-[1rem] text-ink placeholder:text-ink-muted/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-[invalid=true]:border-2 aria-[invalid=true]:border-accent';
    $label = 'block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading';
    $hint = 'mt-2 text-[0.85rem] text-ink-muted';
    $error = 'mt-2 text-[0.9rem] font-bold text-accent';
    $legend = 'font-serif text-[clamp(1.4rem,2.6vw,1.9rem)] font-light leading-tight text-heading';
    $link = 'border-b border-gold font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus';
    $check = 'mt-1 size-5 flex-none accent-[var(--color-gold-deep)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus';
@endphp
<x-page :title="__('ui.apply_meta_title')" :description="__('ui.apply_meta_description')" path="/account/register">
    <x-page-hero :eyebrow="__('ui.apply_eyebrow')" :title="__('ui.apply_title')" :intro="__('ui.apply_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto grid max-w-6xl gap-14 lg:grid-cols-[1fr_1.7fr] lg:gap-20">
            <aside class="space-y-12 lg:sticky lg:top-28 lg:self-start">
                <section aria-labelledby="ready-title">
                    <h2 id="ready-title" class="font-serif text-[1.6rem] font-light text-heading">{{ __('ui.apply_ready_title') }}</h2>
                    <ul class="mt-5 space-y-3">
                        @foreach ($ready as $item)
                            <li class="flex gap-4 leading-relaxed text-ink"><span aria-hidden="true" class="mt-[0.65rem] size-2 flex-none rotate-45 bg-gold"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
                <section aria-labelledby="eligible-title">
                    <h2 id="eligible-title" class="font-serif text-[1.6rem] font-light text-heading">{{ __('ui.apply_eligible_title') }}</h2>
                    <ul class="mt-5 space-y-3">
                        @foreach ($eligible as $item)
                            <li class="flex gap-4 leading-relaxed text-ink"><span aria-hidden="true" class="mt-[0.65rem] size-2 flex-none rotate-45 bg-gold"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
                <p class="leading-relaxed text-ink-muted">{{ __('ui.apply_edition_note') }} <a href="{{ url("/$locale/edition") }}" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.nav_edition') }}</a></p>
            </aside>

            <div>
                <noscript><p class="border-l-2 border-gold pl-4 leading-relaxed text-ink">{{ __('ui.apply_noscript') }}</p></noscript>

                <form x-data="accountForm" hidden x-bind:hidden="waiting" novalidate x-on:submit="submit"
                    data-m-required="{{ __('ui.apply_err_required') }}" data-m-email="{{ __('ui.apply_err_email') }}" data-m-phone="{{ __('ui.apply_err_phone') }}" data-m-password="{{ __('ui.apply_err_password') }}" data-m-confirm="{{ __('ui.apply_err_confirm') }}"
                    data-m-age-min="{{ __('ui.apply_err_age_min') }}" data-m-age-max="{{ __('ui.apply_err_age_max') }}" data-m-date="{{ __('ui.apply_err_date') }}" data-m-file="{{ __('ui.apply_err_file') }}" data-m-checked="{{ __('ui.apply_err_checked') }}"
                    data-m-check="{{ __('ui.apply_check') }}" data-show="{{ __('ui.apply_show') }}" data-hide="{{ __('ui.apply_hide') }}" class="space-y-14">

                    <p role="alert" hidden x-bind:hidden="notFailed" x-text="summary" class="border-l-2 border-accent pl-4 text-[0.95rem] font-bold text-accent"></p>

                    <fieldset class="space-y-6">
                        <legend class="{{ $legend }}"><span aria-hidden="true" class="mr-3 italic text-accent/80">01</span>{{ __('ui.apply_s1_title') }}</legend>
                        <div>
                            <label for="apply-name" class="{{ $label }}">{{ __('ui.apply_name') }}</label>
                            <input id="apply-name" name="name" type="text" autocomplete="name" maxlength="120" required data-rule="required" aria-describedby="apply-name-error" class="{{ $input }}">
                            <p id="apply-name-error" data-error-for="apply-name" hidden class="{{ $error }}"></p>
                        </div>
                        <div>
                            <label for="apply-email" class="{{ $label }}">{{ __('ui.apply_email') }}</label>
                            <input id="apply-email" name="email" type="email" autocomplete="email" maxlength="190" required data-rule="required email" aria-describedby="apply-email-error" class="{{ $input }}">
                            <p id="apply-email-error" data-error-for="apply-email" hidden class="{{ $error }}"></p>
                        </div>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label for="apply-phone" class="{{ $label }}">{{ __('ui.apply_phone') }}</label>
                                <input id="apply-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="30" required data-rule="required phone" x-on:input="copyNumber" aria-describedby="apply-phone-error" class="{{ $input }}">
                                <p id="apply-phone-error" data-error-for="apply-phone" hidden class="{{ $error }}"></p>
                            </div>
                            <div>
                                <label for="apply-whatsapp" class="{{ $label }}">{{ __('ui.apply_whatsapp') }}</label>
                                <input id="apply-whatsapp" name="whatsapp" type="tel" autocomplete="tel" inputmode="tel" maxlength="30" required data-rule="required phone" aria-describedby="apply-whatsapp-error" class="{{ $input }} read-only:bg-panel/60">
                                <p id="apply-whatsapp-error" data-error-for="apply-whatsapp" hidden class="{{ $error }}"></p>
                                <label for="apply-same" class="mt-3 flex min-h-11 items-center gap-3 text-[0.95rem] text-ink"><input id="apply-same" name="same" type="checkbox" x-on:change="sameNumber" class="size-5 accent-[var(--color-gold-deep)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.apply_same') }}</label>
                            </div>
                        </div>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label for="apply-password" class="{{ $label }}">{{ __('ui.apply_password') }}</label>
                                <div class="relative">
                                    <input id="apply-password" name="password" type="password" autocomplete="new-password" maxlength="200" required data-rule="required password" aria-describedby="apply-password-hint apply-password-error" class="{{ $input }} pr-24">
                                    <button type="button" aria-pressed="false" data-target="password" x-on:click="togglePassword" class="absolute right-2 top-[0.85rem] min-h-11 rounded-sm px-3 text-[0.72rem] font-bold uppercase tracking-[0.14em] text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.apply_show') }}</button>
                                </div>
                                <p id="apply-password-hint" class="{{ $hint }}">{{ __('ui.apply_password_hint') }}</p>
                                <p id="apply-password-error" data-error-for="apply-password" hidden class="{{ $error }}"></p>
                            </div>
                            <div>
                                <label for="apply-confirm" class="{{ $label }}">{{ __('ui.apply_confirm') }}</label>
                                <input id="apply-confirm" name="confirm" type="password" autocomplete="new-password" maxlength="200" required data-rule="required confirm" data-confirm="password" aria-describedby="apply-confirm-error" class="{{ $input }}">
                                <p id="apply-confirm-error" data-error-for="apply-confirm" hidden class="{{ $error }}"></p>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="space-y-6">
                        <legend class="{{ $legend }}"><span aria-hidden="true" class="mr-3 italic text-accent/80">02</span>{{ __('ui.apply_s2_title') }}</legend>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label for="apply-dob" class="{{ $label }}">{{ __('ui.apply_dob') }}</label>
                                <input id="apply-dob" name="dob" type="date" autocomplete="bday" required data-rule="required age" aria-describedby="apply-dob-error" class="{{ $input }} focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-focus">
                                <p id="apply-dob-error" data-error-for="apply-dob" hidden class="{{ $error }}"></p>
                            </div>
                            <div>
                                <label for="apply-state" class="{{ $label }}">{{ __('ui.apply_state') }}</label>
                                <select id="apply-state" name="state" required data-rule="required" aria-describedby="apply-state-error" class="{{ $input }}">
                                    <option value="">{{ __('ui.apply_state_pick') }}</option>
                                    @foreach ($states as $value => $name)
                                        <option value="{{ $value }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                                <p id="apply-state-error" data-error-for="apply-state" hidden class="{{ $error }}"></p>
                            </div>
                        </div>
                        <div>
                            <label for="apply-bio" class="{{ $label }}">{{ __('ui.apply_bio') }}</label>
                            <textarea id="apply-bio" name="bio" rows="5" maxlength="800" required data-rule="required" aria-describedby="apply-bio-hint apply-bio-error" class="{{ $input }}"></textarea>
                            <p id="apply-bio-hint" class="{{ $hint }}">{{ __('ui.apply_bio_hint') }}</p>
                            <p id="apply-bio-error" data-error-for="apply-bio" hidden class="{{ $error }}"></p>
                        </div>
                    </fieldset>

                    <fieldset class="space-y-6">
                        <legend class="{{ $legend }}"><span aria-hidden="true" class="mr-3 italic text-accent/80">03</span>{{ __('ui.apply_s3_title') }}</legend>
                        <div>
                            <label for="apply-idkind" class="{{ $label }}">{{ __('ui.apply_idkind') }}</label>
                            <select id="apply-idkind" name="idkind" required data-rule="required" aria-describedby="apply-idkind-hint apply-idkind-error" class="{{ $input }}">
                                <option value="">{{ __('ui.apply_state_pick') }}</option>
                                @foreach ($documents as $value => $name)
                                    <option value="{{ $value }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            <p id="apply-idkind-hint" class="{{ $hint }}">{{ __('ui.apply_id_note') }}</p>
                            <p id="apply-idkind-error" data-error-for="apply-idkind" hidden class="{{ $error }}"></p>
                        </div>
                        <div>
                            <label for="apply-idfile" class="{{ $label }}">{{ __('ui.apply_idfile') }}</label>
                            <input id="apply-idfile" name="idfile" type="file" accept="image/*,application/pdf" required data-rule="required" aria-describedby="apply-idfile-hint apply-idfile-error" class="{{ $input }} file:mr-4 file:rounded-sm file:border-0 file:bg-scrim file:px-4 file:py-2 file:text-[0.75rem] file:font-bold file:uppercase file:tracking-[0.12em] file:text-on-media">
                            <p id="apply-idfile-hint" class="{{ $hint }}">{{ __('ui.apply_idfile_hint') }}</p>
                            <p id="apply-idfile-error" data-error-for="apply-idfile" hidden class="{{ $error }}"></p>
                        </div>
                        <div>
                            <label for="apply-photo" class="{{ $label }}">{{ __('ui.apply_photo') }}</label>
                            <input id="apply-photo" name="photo" type="file" accept="image/*" required data-rule="required" aria-describedby="apply-photo-hint apply-photo-error" class="{{ $input }} file:mr-4 file:rounded-sm file:border-0 file:bg-scrim file:px-4 file:py-2 file:text-[0.75rem] file:font-bold file:uppercase file:tracking-[0.12em] file:text-on-media">
                            <p id="apply-photo-hint" class="{{ $hint }}">{{ __('ui.apply_photo_hint') }}</p>
                            <p id="apply-photo-error" data-error-for="apply-photo" hidden class="{{ $error }}"></p>
                        </div>
                        <div>
                            <label for="apply-photos" class="{{ $label }}">{{ __('ui.apply_photos') }}</label>
                            <input id="apply-photos" name="photos" type="file" accept="image/*" multiple class="{{ $input }} file:mr-4 file:rounded-sm file:border-0 file:bg-scrim file:px-4 file:py-2 file:text-[0.75rem] file:font-bold file:uppercase file:tracking-[0.12em] file:text-on-media">
                        </div>
                    </fieldset>

                    <fieldset class="space-y-2">
                        <legend class="{{ $legend }} mb-4"><span aria-hidden="true" class="mr-3 italic text-accent/80">04</span>{{ __('ui.apply_s4_title') }}</legend>
                        @foreach ($declarations as $declaration => $sentence)
                            <div>
                                <label for="apply-{{ $declaration }}" class="flex min-h-11 items-start gap-4 leading-relaxed text-ink"><input id="apply-{{ $declaration }}" name="{{ $declaration }}" type="checkbox" required data-rule="required" aria-describedby="apply-{{ $declaration }}-error" class="{{ $check }}"><span>{{ $sentence }}</span></label>
                                <p id="apply-{{ $declaration }}-error" data-error-for="apply-{{ $declaration }}" hidden class="{{ $error }} ml-9"></p>
                            </div>
                        @endforeach
                        <div>
                            <label for="apply-d4" class="flex min-h-11 items-start gap-4 leading-relaxed text-ink"><input id="apply-d4" name="d4" type="checkbox" required data-rule="required" aria-describedby="apply-d4-links apply-d4-error" class="{{ $check }}"><span>{{ __('ui.apply_d4') }}</span></label>
                            <p id="apply-d4-links" class="ml-9 flex flex-wrap gap-x-6 text-[0.95rem]">
                                <a href="{{ url("/$locale/rules") }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.nav_rules') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a>
                                <a href="{{ url("/$locale/terms") }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.footer_terms') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a>
                                <a href="{{ url("/$locale/privacy") }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.footer_privacy') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a>
                            </p>
                            <p id="apply-d4-error" data-error-for="apply-d4" hidden class="{{ $error }} ml-9"></p>
                        </div>
                        <div>
                            <label for="apply-d5" class="flex min-h-11 items-start gap-4 leading-relaxed text-ink"><input id="apply-d5" name="d5" type="checkbox" required data-rule="required" aria-describedby="apply-d5-error" class="{{ $check }}"><span>{{ __('ui.apply_d5') }}</span></label>
                            <p id="apply-d5-error" data-error-for="apply-d5" hidden class="{{ $error }} ml-9"></p>
                        </div>
                    </fieldset>

                    <div>
                        <button type="submit" class="inline-flex min-h-12 items-center rounded-sm bg-scrim px-9 py-3 text-[0.75rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.apply_submit') }}</button>
                        <p class="mt-6 text-[0.95rem] text-ink-muted">{{ __('ui.apply_have') }} <a href="{{ url("/$locale/account/login") }}" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.apply_signin') }}</a></p>
                    </div>

                    <div role="status" hidden x-bind:hidden="notPassed" class="border border-dashed border-ink-muted/60 p-6 md:p-8">
                        <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.apply_preview_title') }}</p>
                        <p class="mt-4 leading-relaxed text-ink">{{ __('ui.apply_preview_text') }}</p>
                        <p class="mt-4"><a href="{{ url("/$locale/edition") }}" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.nav_edition') }}</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-page>
