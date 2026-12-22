@props(['target', 'now', 'size' => 'large', 'reload' => false])
{{-- Counts down to `target` by the server's clock, which travels in `now`, never the visitor's. With `reload` the page asks for itself again a moment after the count reaches zero, to show the new state. --}}
<div x-data="countdown" data-target="{{ $target }}" data-now="{{ $now }}" @if ($reload) data-reload @endif {{ $attributes }}>
    <div aria-hidden="true" @class(['grid grid-cols-4', 'mx-auto mt-8 max-w-3xl gap-2 min-[400px]:gap-3 md:gap-6' => $size === 'large', 'gap-2' => $size === 'compact'])>
        @foreach (['days' => __('ui.events_days'), 'hours' => __('ui.events_hours'), 'minutes' => __('ui.events_minutes'), 'seconds' => __('ui.events_seconds')] as $unit => $label)
            <div @class(['min-w-0 border border-current/25 text-center', 'px-1 py-5 min-[400px]:px-2 md:py-8' => $size === 'large', 'px-1 py-3' => $size === 'compact'])>
                <span x-text="{{ $unit }}" @class(['block font-serif font-light italic leading-none tabular-nums text-gold-bright', 'text-[clamp(1.5rem,6.5vw,4.75rem)]' => $size === 'large', 'text-2xl' => $size === 'compact'])>--</span>
                <span @class(['block font-bold uppercase [overflow-wrap:anywhere]', 'mt-3 text-[0.55rem] tracking-[0.08em] min-[400px]:text-[0.62rem] min-[400px]:tracking-[0.18em] md:text-[0.7rem]' => $size === 'large', 'mt-1.5 text-[0.55rem] tracking-[0.06em]' => $size === 'compact'])>{{ $label }}</span>
            </div>
        @endforeach
    </div>
    <p x-show="over" x-cloak class="mt-6 text-center font-serif text-xl italic text-gold-bright">{{ __('ui.events_started') }}</p>
</div>
