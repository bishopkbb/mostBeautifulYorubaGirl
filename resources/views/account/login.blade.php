@php
    $locale = app()->getLocale();
    $input = 'mt-2 block w-full rounded-sm border border-ink-muted/60 bg-page px-4 py-3 text-[1rem] text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus aria-[invalid=true]:border-2 aria-[invalid=true]:border-accent';
    $label = 'block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-heading';
    $error = 'mt-2 text-[0.9rem] font-bold text-accent';
    $link = 'border-b border-gold font-bold text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus';
@endphp
<x-page :title="__('ui.login_meta_title')" :description="__('ui.login_meta_description')" path="/account/login">
    <x-page-hero :eyebrow="__('ui.login_eyebrow')" :title="__('ui.login_title')" :intro="__('ui.login_intro')" />

    <div class="overflow-x-clip px-6 pb-24 md:pb-32">
        <div class="mx-auto max-w-md">
            <noscript><p class="border-l-2 border-gold pl-4 leading-relaxed text-ink">{{ __('ui.apply_noscript') }}</p></noscript>

            <form x-data="accountForm" hidden x-bind:hidden="waiting" novalidate x-on:submit="submit"
                data-m-required="{{ __('ui.apply_err_required') }}" data-m-email="{{ __('ui.apply_err_email') }}" data-m-check="{{ __('ui.apply_check') }}" data-show="{{ __('ui.apply_show') }}" data-hide="{{ __('ui.apply_hide') }}" class="space-y-6">

                <p role="alert" hidden x-bind:hidden="notFailed" x-text="summary" class="border-l-2 border-accent pl-4 text-[0.95rem] font-bold text-accent"></p>

                <div>
                    <label for="login-email" class="{{ $label }}">{{ __('ui.apply_email') }}</label>
                    <input id="login-email" name="email" type="email" autocomplete="email" maxlength="190" required data-rule="required email" aria-describedby="login-email-error" class="{{ $input }}">
                    <p id="login-email-error" data-error-for="login-email" hidden class="{{ $error }}"></p>
                </div>
                <div>
                    <label for="login-password" class="{{ $label }}">{{ __('ui.apply_password') }}</label>
                    <div class="relative">
                        <input id="login-password" name="password" type="password" autocomplete="current-password" maxlength="200" required data-rule="required" aria-describedby="login-password-error" class="{{ $input }} pr-24">
                        <button type="button" aria-pressed="false" data-target="password" x-on:click="togglePassword" class="absolute right-2 top-[0.85rem] min-h-11 rounded-sm px-3 text-[0.72rem] font-bold uppercase tracking-[0.14em] text-heading hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.apply_show') }}</button>
                    </div>
                    <p id="login-password-error" data-error-for="login-password" hidden class="{{ $error }}"></p>
                </div>
                <label for="login-remember" class="flex min-h-11 items-start gap-4 leading-relaxed text-ink"><input id="login-remember" name="remember" type="checkbox" class="mt-1 size-5 flex-none accent-[var(--color-gold-deep)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"><span>{{ __('ui.login_remember') }}</span></label>

                <button type="submit" class="inline-flex min-h-12 items-center rounded-sm bg-scrim px-9 py-3 text-[0.75rem] font-bold uppercase tracking-[0.16em] text-on-media hover:bg-gold hover:text-on-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">{{ __('ui.login_submit') }}</button>

                <p class="text-[0.95rem] text-ink-muted">{{ __('ui.login_forgot') }} <a href="{{ url("/$locale/contact") }}" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.login_forgot_link') }}</a></p>
                <p class="text-[0.95rem] text-ink-muted">{{ __('ui.login_new') }} <a href="{{ url("/$locale/account/register") }}" class="inline-flex min-h-11 items-center {{ $link }}">{{ __('ui.login_apply') }}</a></p>

                <div role="status" hidden x-bind:hidden="notPassed" class="border border-dashed border-ink-muted/60 p-6">
                    <p class="inline-block rounded-full bg-badge px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-badge-ink">{{ __('ui.apply_preview_title') }}</p>
                    <p class="mt-4 leading-relaxed text-ink">{{ __('ui.login_preview_text') }}</p>
                </div>
            </form>
        </div>
    </div>
</x-page>
