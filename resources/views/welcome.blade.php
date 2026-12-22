<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @include('partials.head-icons')
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page text-ink">
    <x-navbar overlay />
    <main>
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
