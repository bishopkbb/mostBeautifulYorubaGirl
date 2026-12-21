@props(['href'])
{{-- PLACEHOLDER wordmark until the logo file arrives. --}}
<a href="{{ $href }}" {{ $attributes->class(['inline-flex items-center gap-2 text-current focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current']) }}>
    <x-icon name="crown" class="size-8 text-gold" />
    <span class="font-serif text-sm font-semibold uppercase leading-tight tracking-wider">Most Beautiful <br>Yoruba Girl</span>
</a>
