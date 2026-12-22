@php
    $locale = app()->getLocale();
    $locales = ['en' => 'en_NG', 'yo' => 'yo_NG'];
@endphp
<title>{{ __('ui.meta_title') }}</title>
<meta name="description" content="{{ __('ui.meta_description') }}">
<link rel="canonical" href="{{ url('/'.$locale) }}">
@foreach ($locales as $code => $region)
    <link rel="alternate" hreflang="{{ $code }}" href="{{ url('/'.$code) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ url('/en') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ __('ui.meta_title') }}">
<meta property="og:description" content="{{ __('ui.meta_description') }}">
<meta property="og:url" content="{{ url('/'.$locale) }}">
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
