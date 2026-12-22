<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.head-meta')
    @include('partials.head-icons')
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page text-ink">
    <a href="#main" class="fixed left-3 top-3 z-[60] -translate-y-24 rounded-sm bg-on-media px-5 py-3 text-sm font-bold text-scrim focus:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-media-focus">{{ __('ui.skip_to_main') }}</a>
    <x-navbar overlay />
    <main id="main" tabindex="-1" class="focus:outline-none">
        <x-hero />
        <x-welcome />
        <x-convener />
        <x-parts />
        <x-eligibility />
        <x-why />
        <x-contestants />
        <x-events />
        <x-testimonials />
        <x-sponsors />
        <x-gallery-teaser />
    </main>
    <x-footer />
</body>
</html>
