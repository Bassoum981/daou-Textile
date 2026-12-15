@props(['variant' => 'header', 'height' => 'h-10 sm:h-12'])

{{-- Logo du kit : version « couleur » sur fond clair, « negatif » en mode sombre. variant="monogramme" : le DT seul. --}}
@php
    $file = $variant === 'monogramme' ? 'daou-monogramme' : "daou-logo-{$variant}";
    $dimensions = ['header' => [745, 200], 'monogramme' => [200, 200]][$variant] ?? null;
@endphp

<picture>
    <source srcset="{{ asset("images/logo/{$file}-negatif.svg") }}" media="(prefers-color-scheme: dark)" data-dark-source>
    <img
        src="{{ asset("images/logo/{$file}-couleur.svg") }}"
        alt="Daou Textile"
        @class([$height, 'w-auto'])
        @if ($dimensions) width="{{ $dimensions[0] }}" height="{{ $dimensions[1] }}" @endif
    >
</picture>
