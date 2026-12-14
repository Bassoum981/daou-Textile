{{--
    Cadre floral aux couleurs du logo : double filet (rouge Daou + noir) et fleurs à cinq pétales
    posées sur les coins. Le disque derrière chaque fleur ($backdrop = couleur du fond autour du cadre) coupe le filet, comme une broderie.
--}}
@props(['backdrop' => 'bg-paper dark:bg-ink'])

@php
    $flower = fn (string $classes): string => <<<SVG
        <svg viewBox="0 0 24 24" class="pointer-events-none absolute z-10 text-brand {$backdrop} {$classes}" aria-hidden="true">
            <g fill="currentColor">
                <ellipse cx="12" cy="6" rx="3" ry="5.2"/>
                <ellipse cx="12" cy="6" rx="3" ry="5.2" transform="rotate(72 12 12)"/>
                <ellipse cx="12" cy="6" rx="3" ry="5.2" transform="rotate(144 12 12)"/>
                <ellipse cx="12" cy="6" rx="3" ry="5.2" transform="rotate(216 12 12)"/>
                <ellipse cx="12" cy="6" rx="3" ry="5.2" transform="rotate(288 12 12)"/>
            </g>
            <circle cx="12" cy="12" r="2.6" class="fill-paper dark:fill-ink"/>
            <circle cx="12" cy="12" r="1.2" class="fill-ink dark:fill-paper"/>
        </svg>
        SVG;
@endphp

<div {{ $attributes->class(['relative border border-brand p-2 sm:p-2.5']) }}>
    {!! $flower('-top-3 -left-3 size-6 rounded-full p-0.5') !!}
    {!! $flower('-top-3 -right-3 size-6 rounded-full p-0.5') !!}
    {!! $flower('-bottom-3 -left-3 size-6 rounded-full p-0.5') !!}
    {!! $flower('-bottom-3 -right-3 size-6 rounded-full p-0.5') !!}
    {!! $flower('-top-2 left-1/2 size-4 -translate-x-1/2 rounded-full px-0.5') !!}

    <div class="relative border border-ink/80 dark:border-white/60">
        {{ $slot }}
    </div>
</div>
