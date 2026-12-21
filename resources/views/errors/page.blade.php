<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $status }}</title>
    @include('partials.head-icons')
</head>
<body>
<main>
    <h1>{{ $status }}</h1>
    <p>{{ $message }}</p>
    <p>{{ __('errors.reference') }}: {{ $requestId }}</p>
</main>
</body>
</html>
