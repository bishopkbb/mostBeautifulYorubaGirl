@props(['bar' => false])
<button
    type="button"
    x-data="themeSwitch"
    x-cloak
    x-on:click="toggle"
    x-bind:aria-label="label"
    aria-label="{{ __('ui.theme_to_dark') }}"
    data-to-dark="{{ __('ui.theme_to_dark') }}"
    data-to-light="{{ __('ui.theme_to_light') }}"
    {{ $attributes->class([$bar ? 'size-8 border-topbar-accent/60 text-topbar-accent hover:bg-topbar-accent/15 focus-visible:outline-topbar-focus' : 'size-10 border-outline bg-surface text-ink focus-visible:outline-focus', 'inline-flex items-center justify-center rounded-full border focus-visible:outline-2 focus-visible:outline-offset-2']) }}
>
    <svg x-show="isLight" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <svg x-show="isDark" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4 1.4-1.4" stroke-linecap="round"/>
    </svg>
</button>
