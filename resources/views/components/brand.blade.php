@props(['href'])
{{-- Interim logo, cut from the owner's screenshot. Replace public/images/logo.webp with the original transparent file. --}}
<a href="{{ $href }}" {{ $attributes->class(['inline-flex items-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current']) }}>
    <img src="{{ asset('images/logo.webp') }}" alt="Most Beautiful Yoruba Girl" width="103" height="64" class="h-16 w-auto">
</a>
