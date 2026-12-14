@props([
    'title' => null,
    'description' => 'Daou Textile, Grand Marché de Bamako : bazin riche, tissus 100 % coton, tissus brodés et prêt-à-porter. Commandez sur WhatsApp, livraison au Mali, au Burkina Faso et à l\'international.',
    'image' => null,
    'imageWidth' => null,
    'imageHeight' => null,
    'imageAlt' => null,
    'ogType' => 'website',
    'canonical' => null,
    'overlayHeader' => false,
])

@php
    $pageTitle = $title ? "{$title} · Daou Textile" : 'Daou Textile — Bazin, tissus et brodé à Bamako';
    $canonicalUrl = $canonical ?? url()->current();
    // Image d'aperçu (WhatsApp, Facebook) : celle de la page, sinon l'image de marque 1200 × 630.
    $ogImage = $image ?? asset('og-image-1200x630.png');
    $ogImageWidth = $image ? $imageWidth : 1200;
    $ogImageHeight = $image ? $imageHeight : 630;
    $ogImageAlt = $imageAlt ?? 'Daou Textile — Bazin, tissus et brodé au Grand Marché de Bamako';
    $phones = array_values(array_filter((array) ($shop['phones'] ?? [])));
    $socials = array_values(array_filter((array) ($shop['social_links'] ?? [])));

    $localBusiness = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ClothingStore',
        'name' => 'Daou Textile',
        'slogan' => 'La meilleure qualité est au rendez-vous',
        'url' => url('/'),
        'logo' => asset('android-chrome-512x512.png'),
        'image' => asset('og-image-1200x630.png'),
        'telephone' => \App\Support\PhoneNumber::normalize($phones[0] ?? null),
        'email' => $shop['email'] ?? null,
        'currenciesAccepted' => 'XOF',
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $shop['address'] ?? null,
            'addressLocality' => 'Bamako',
            'addressCountry' => 'ML',
        ]),
        'sameAs' => $socials ?: null,
    ]);
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    {{-- Active les animations d'apparition seulement si JavaScript tourne (sinon tout reste visible). --}}
    <script>document.documentElement.classList.add('js')</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#111111" media="(prefers-color-scheme: dark)">

    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="Daou Textile">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    @if ($ogImageWidth && $ogImageHeight)
        <meta property="og:image:width" content="{{ $ogImageWidth }}">
        <meta property="og:image:height" content="{{ $ogImageHeight }}">
    @endif
    <meta property="og:image:alt" content="{{ $ogImageAlt }}">
    <meta name="twitter:card" content="summary_large_image">

    {{ $head ?? '' }}

    <script type="application/ld+json">{!! json_encode($localBusiness, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-paper font-sans text-ink antialiased dark:bg-ink dark:text-neutral-100">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-white">
        Aller au contenu
    </a>

    <x-site.header :phones="$phones" :whatsapp-url="$whatsappUrl" :overlay="$overlayHeader" :socials="array_filter((array) ($shop['social_links'] ?? []))" />

    <main id="contenu">
        {{ $slot }}
    </main>

    <x-site.footer :shop="$shop" :phones="$phones" :whatsapp-url="$whatsappUrl" />

    @if ($whatsappUrl)
        <x-site.whatsapp-button />
    @endif
</body>
</html>
