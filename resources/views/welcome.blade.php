<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page text-ink">
    <x-navbar overlay />
    {{-- PLACEHOLDER for the video hero (FE-3): a dark full-screen block, then more page so the bar can be seen turning solid. --}}
    <main>
        <section class="flex min-h-screen items-center justify-center bg-scrim px-6 text-center text-on-media">
            <h1 class="font-serif text-4xl font-bold uppercase tracking-wide">{{ config('app.name') }}</h1>
        </section>
        <section class="min-h-screen p-6"></section>
    </main>
</body>
</html>
