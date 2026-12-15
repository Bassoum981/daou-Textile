@props(['priority' => false])

{{--
    Fond texturé de la couverture, selon le thème (système ou choix du visiteur) :
    sable damassé en mode clair (assets/Daou-Textile-Logo-Kit/cover-mode-clair), noir en mode sombre.
    Les sources « sombre » passent en premier : le navigateur retient la première qui correspond.
    data-dark-source : condition réécrite quand le visiteur force un thème (components/site/theme-script).
    Décoratif (alt vide) : le texte de la couverture est en HTML par-dessus.
--}}
@php
    $clair = fn (string $format, array $widths): string => collect($widths)
        ->map(fn (int $width, string $size): string => asset("images/cover/clair/daou-cover-clair-fond-{$format}-{$size}.webp")." {$width}w")
        ->implode(', ');
@endphp

<picture>
    <source type="image/webp" media="(prefers-color-scheme: dark) and (max-width: 1023px)" data-dark-source srcset="{{ asset('images/cover/daou-cover-fond-1080.webp') }}">
    <source type="image/webp" media="(prefers-color-scheme: dark)" data-dark-source srcset="{{ asset('images/cover/daou-cover-fond-1920x1080.webp') }}">
    <source type="image/webp" media="(max-width: 767px)" sizes="100vw" srcset="{{ $clair('mobile', ['720x900' => 720, '1080x1350' => 1080, '1440x1800' => 1440]) }}">
    <source type="image/webp" sizes="100vw" srcset="{{ $clair('desktop', ['1280x720' => 1280, '1920x1080' => 1920, '2560x1440' => 2560]) }}">
    <img
        src="{{ asset('images/cover/clair/daou-cover-clair-fond-desktop-1920x1080.jpg') }}"
        alt=""
        width="1920"
        height="1080"
        decoding="async"
        @if ($priority) fetchpriority="high" @endif
        {{ $attributes->class('absolute inset-0 -z-10 size-full object-cover') }}
    >
</picture>
