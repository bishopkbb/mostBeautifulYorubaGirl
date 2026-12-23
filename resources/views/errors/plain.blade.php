<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} ({{ $status }})</title>
    @include('partials.head-icons')
</head>
<body>
<main>
    <h1>{{ $title }}</h1>
    <p>{{ $message }}</p>
    <p><a href="{{ url('/'.app()->getLocale()) }}">{{ __('errors.home') }}</a></p>
    <p>{{ __('errors.reference') }}: {{ $requestId }}</p>
</main>
</body>
</html>
