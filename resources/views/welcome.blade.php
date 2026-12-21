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
    <x-topbar />
    <main class="p-6">
        <h1 class="text-heading text-3xl">{{ config('app.name') }}</h1>
    </main>
</body>
</html>
