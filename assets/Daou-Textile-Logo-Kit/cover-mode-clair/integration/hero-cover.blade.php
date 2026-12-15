{{--
    Daou Textile — Couverture page d'accueil (mode clair, fond Sable #E2DCCE)
    Fichier : resources/views/components/hero-cover.blade.php
    Usage   : <x-hero-cover />                 → image avec logo intégré
              <x-hero-cover :overlay="true" /> → fond seul + logo SVG et texte en HTML
    Images  : copier desktop/, mobile/ et fond/ dans public/images/cover/
--}}
@props(['overlay' => false])

@php
    $dir     = 'images/cover';

    // Construit un srcset à partir d'une liste de largeurs
    $srcset = function (string $folder, string $base, array $sizes, string $ext) use ($dir): string {
        return collect($sizes)
            ->map(fn (array $s) => asset("{$dir}/{$folder}/{$base}-{$s[0]}x{$s[1]}.{$ext}") . " {$s[0]}w")
            ->implode(', ');
    };

    $desktopSizes = [[1280, 720], [1920, 1080], [2560, 1440]];
    $mobileSizes  = [[720, 900], [1080, 1350], [1440, 1800]];

    $desktop = $overlay ? ['fond', 'daou-cover-clair-fond-desktop'] : ['desktop', 'daou-cover-clair-desktop'];
    $mobile  = $overlay ? ['fond', 'daou-cover-clair-fond-mobile']  : ['mobile', 'daou-cover-clair-mobile'];
@endphp

<section {{ $attributes->merge(['class' => 'dt-cover']) }} aria-label="Daou Textile">
    <picture>
        <source media="(max-width: 767px)" type="image/webp"
                srcset="{{ $srcset($mobile[0], $mobile[1], $mobileSizes, 'webp') }}" sizes="100vw">
        <source media="(max-width: 767px)" type="image/jpeg"
                srcset="{{ $srcset($mobile[0], $mobile[1], $mobileSizes, 'jpg') }}" sizes="100vw">
        <source type="image/webp"
                srcset="{{ $srcset($desktop[0], $desktop[1], $desktopSizes, 'webp') }}" sizes="100vw">
        <img class="dt-cover__img"
             src="{{ asset("{$dir}/{$desktop[0]}/{$desktop[1]}-1920x1080.jpg") }}"
             srcset="{{ $srcset($desktop[0], $desktop[1], $desktopSizes, 'jpg') }}" sizes="100vw"
             alt="{{ $overlay ? '' : 'Daou Textile — Bazin, tissus, brodé — Grand Marché de Bamako' }}"
             width="1920" height="1080" fetchpriority="high" decoding="async">
    </picture>

    @if ($overlay)
        <div class="dt-cover__content">
            <img src="{{ asset('images/logo/daou-logo-vertical-couleur.svg') }}"
                 alt="Daou Textile" class="dt-cover__logo" width="574" height="410">
            <h1 class="dt-cover__title">Bazin, tissus et brodé au Grand Marché de Bamako</h1>
            {{ $slot }}
        </div>
    @else
        <h1 class="sr-only">Daou Textile — Bazin, tissus et brodé au Grand Marché de Bamako</h1>
        {{ $slot }}
    @endif
</section>
