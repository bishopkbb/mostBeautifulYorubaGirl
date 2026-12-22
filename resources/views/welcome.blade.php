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
    {{-- The sections after the hero come in the next steps. The empty block lets the bar turn solid as the page scrolls. --}}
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
        <section class="min-h-screen p-6"></section>
    </main>
</body>
</html>
