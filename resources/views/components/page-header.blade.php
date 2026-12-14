@props(['title', 'intro' => null, 'eyebrow' => null, 'breadcrumb' => null])

{{--
    Bandeau de titre des pages intérieures : fond texturé de la couverture (comme l'accueil), texte blanc,
    filet rouge. $breadcrumb : items du fil d'Ariane, ou null pour « Accueil / titre ».
--}}
<header {{ $attributes->class('page-banner relative isolate mb-12 overflow-hidden bg-ink text-white sm:mb-16') }}>
    <picture>
        <source type="image/webp" media="(max-width: 1023px)" srcset="{{ asset('images/cover/daou-cover-fond-1080.webp') }}">
        <source type="image/webp" srcset="{{ asset('images/cover/daou-cover-fond-1920x1080.webp') }}">
        <img src="{{ asset('images/cover/daou-cover-fond-1920x1080.jpg') }}" alt="" width="1920" height="1080" decoding="async" class="page-banner-image absolute inset-0 -z-10 size-full object-cover">
    </picture>

    <div class="mx-auto flex max-w-3xl flex-col items-center gap-5 px-6 pt-10 pb-12 text-center sm:gap-6 sm:pt-16 sm:pb-20">
        <x-breadcrumb
            :items="$breadcrumb ?? [['label' => 'Accueil', 'url' => route('home')], ['label' => $title, 'url' => null]]"
            class="justify-center !text-white/55 [&_[aria-current]]:!text-white [&_a:hover]:!text-white"
        />
        @if ($eyebrow)
            <p class="eyebrow !text-white/60">{{ $eyebrow }}</p>
        @endif
        <h1 class="display-title text-4xl sm:text-5xl lg:text-6xl">{{ $title }}</h1>
        <span class="h-0.5 w-10 bg-brand" aria-hidden="true"></span>
        @if ($intro)
            <p class="max-w-xl text-base leading-relaxed whitespace-pre-line text-white/75 sm:text-lg">@fr($intro)</p>
        @endif
        {{ $slot }}
    </div>
</header>
