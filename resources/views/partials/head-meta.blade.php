@php
    $path = $path ?? '';
    $locale = app()->getLocale();
    $locales = ['en' => 'en_NG', 'yo' => 'yo_NG'];
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if ($noindex ?? false)
    <meta name="robots" content="noindex">
@else
    <link rel="canonical" href="{{ url('/'.$locale.$path) }}">
    @foreach ($locales as $code => $region)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ url('/'.$code.$path) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url('/en'.$path) }}">
@endif
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url('/'.$locale.$path) }}">
<meta property="og:image" content="{{ asset('images/og.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="{{ $locales[$locale] ?? 'en_NG' }}">
@foreach ($locales as $code => $region)
    @continue($code === $locale)
    <meta property="og:locale:alternate" content="{{ $region }}">
@endforeach
<meta name="twitter:card" content="summary_large_image">
{{-- The one font file every first screen needs, fetched while the stylesheet is still loading. --}}
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/montserrat/files/montserrat-latin-wght-normal.woff2') }}">
