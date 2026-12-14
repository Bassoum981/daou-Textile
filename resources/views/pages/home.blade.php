@php
    $aboutExcerpt = \Illuminate\Support\Str::limit(trim((string) ($shop['about_text'] ?? '')), 320);
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(($shop['address'] ?? 'Grand Marché de Bamako').', Bamako, Mali');
    $firstPhone = array_values(array_filter((array) ($shop['phones'] ?? [])))[0] ?? null;
    $categories = $categories->filter(fn ($category) => $category->visible_products_count > 0)->values();
@endphp

<x-layouts.app :overlay-header="true">
    {{-- Ouverture : couverture du kit (fond texturé noir) recomposée en HTML, texte net et indexable --}}
    <section class="relative isolate -mt-16 flex h-[85svh] min-h-[34rem] items-center justify-center overflow-hidden bg-ink text-white sm:-mt-20 sm:h-[94svh]">
        <picture>
            <source type="image/webp" media="(max-width: 1023px)" srcset="{{ asset('images/cover/daou-cover-fond-1080.webp') }}">
            <source type="image/webp" srcset="{{ asset('images/cover/daou-cover-fond-1920x1080.webp') }}">
            <img
                src="{{ asset('images/cover/daou-cover-fond-1920x1080.jpg') }}"
                alt=""
                width="1920"
                height="1080"
                class="hero-image absolute inset-0 -z-10 size-full object-cover"
                fetchpriority="high"
                decoding="async"
            >
        </picture>

        <div class="flex flex-col items-center gap-6 px-6 pt-16 text-center sm:gap-7">
            <img src="{{ asset('images/logo/daou-monogramme-negatif.svg') }}" alt="" class="hero-logo h-28 w-auto sm:h-40 lg:h-48" style="--hero-delay: 600ms" width="200" height="200">
            <h1 class="hero-title display-title display-xl tracking-[0.08em] uppercase" style="--hero-delay: 1100ms">Daou Textile</h1>
            <p class="hero-rise flex items-center gap-4 caps font-medium [--caps-tracking:0.3em] text-white/90 sm:text-sm" style="--hero-delay: 1700ms">
                <span class="h-px w-8 bg-brand sm:w-14" aria-hidden="true"></span>
                Bazin · Tissus · Brodé
                <span class="h-px w-8 bg-brand sm:w-14" aria-hidden="true"></span>
            </p>
            <p class="hero-rise caps-sm [--caps-tracking:0.3em] text-white/55 sm:text-xs" style="--hero-delay: 2100ms">Grand Marché · Bamako</p>
            <a href="{{ route('catalogue.index') }}" class="hero-rise btn-light mt-4" style="--hero-delay: 2500ms">Découvrir les collections</a>
        </div>

        {{-- Invitation à défiler : un filet qui s'écoule, effacé dès le premier défilement --}}
        <div class="hero-scroll pointer-events-none absolute bottom-6 left-1/2 flex -translate-x-1/2 flex-col items-center gap-3 sm:bottom-10 [@media(max-height:640px)]:hidden" aria-hidden="true">
            <span class="caps-sm [--caps-tracking:0.3em] text-white/50">Défiler</span>
            <span class="hero-scroll-line relative block h-10 w-px overflow-hidden bg-white/20 sm:h-14"></span>
        </div>
    </section>

    {{-- Manifeste --}}
    <section class="mx-auto max-w-3xl px-6 py-24 text-center sm:py-36" data-reveal>
        <p class="eyebrow eyebrow-rule">Bazin · Tissus · Brodé</p>
        <p class="mt-8 font-display display-sm tracking-[0.02em] text-balance sm:display-md">
            Bazin riche, coton et broderies choisis un à un, pour vos grandes occasions comme pour chaque jour.
        </p>
        <p class="mt-8 text-base leading-relaxed text-neutral-600 dark:text-neutral-400">
            La confiance dans l'exécution de vos commandes est notre priorité.
        </p>
    </section>

    {{-- Collections : grandes images par catégorie --}}
    @if ($categories->isNotEmpty())
        <section class="pb-24 sm:pb-36" aria-labelledby="titre-collections">
            <div class="flex flex-col items-center gap-4 px-6 text-center" data-reveal>
                <p class="eyebrow">Les collections</p>
                <h2 id="titre-collections" class="display-title display-md">Nos tissus</h2>
            </div>

            <ul class="mt-12 flex snap-x snap-mandatory gap-4 overflow-x-auto px-6 pb-2 [scrollbar-width:none] sm:mx-auto sm:grid sm:max-w-[90rem] sm:grid-cols-2 sm:gap-6 sm:overflow-visible sm:px-8 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <li class="w-[78vw] shrink-0 snap-center sm:w-auto" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <a href="{{ route('catalogue.category', $category->slug) }}" class="group block focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">
                            <x-product-image :media="$categoryCovers[$category->id] ?? null" :alt="$category->name" sizes="(min-width: 1024px) 22vw, (min-width: 640px) 45vw, 78vw" />
                            <span class="mt-5 flex flex-col items-center gap-1.5 text-center">
                                <span class="font-display text-lg font-semibold tracking-[0.04em]">{{ $category->name }}</span>
                                <span class="caps-sm text-muted transition group-hover:text-brand-dark dark:text-neutral-400 dark:group-hover:text-brand">
                                    {{ trans_choice(':count pièce|:count pièces', $category->visible_products_count) }}
                                </span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- La sélection --}}
    @if ($featured->isNotEmpty())
        <section class="mx-auto max-w-[90rem] px-6 pb-24 sm:px-8 sm:pb-36" aria-labelledby="titre-selection">
            <div class="flex flex-col items-center gap-4 text-center" data-reveal>
                <p class="eyebrow">Nos coups de cœur</p>
                <h2 id="titre-selection" class="display-title display-md">La sélection</h2>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-14 sm:gap-x-6 lg:grid-cols-4">
                @foreach ($featured as $product)
                    <div class="flex" data-reveal style="--reveal-delay: {{ ($loop->index % 4) * 120 }}ms">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
            <div class="mt-16 flex justify-center" data-reveal>
                <a href="{{ route('catalogue.index') }}" class="btn-outline">Voir toutes les collections</a>
            </div>
        </section>
    @endif

    {{-- La Maison --}}
    <section class="bg-mist dark:bg-neutral-900" aria-labelledby="titre-maison">
        <div class="mx-auto grid max-w-[90rem] items-center gap-12 px-6 py-24 sm:px-8 sm:py-32 md:grid-cols-2 lg:gap-24">
            <x-founder-portrait :shop="$shop" frame-backdrop="bg-mist dark:bg-neutral-900" class="mx-auto w-full max-w-md" data-reveal />
            <div class="flex flex-col items-center gap-6 text-center md:items-start md:text-left" data-reveal style="--reveal-delay: 150ms">
                <p class="eyebrow eyebrow-rule">La Maison</p>
                <h2 id="titre-maison" class="display-title display-md">Une maison de confiance au cœur de Bamako</h2>
                @if ($aboutExcerpt !== '')
                    <p class="max-w-lg leading-relaxed whitespace-pre-line text-neutral-600 dark:text-neutral-300">@fr($aboutExcerpt)</p>
                @endif
                <a href="{{ route('about') }}" class="link-luxe mt-2">Découvrir la Maison</a>
            </div>
        </div>
    </section>

    {{-- Nouveautés (masquées si tous les produits figurent déjà dans la sélection) --}}
    @if ($latest->isNotEmpty() || $featured->isEmpty())
    <section id="nouveautes" class="mx-auto max-w-[90rem] scroll-mt-24 px-6 py-24 sm:px-8 sm:py-36" aria-labelledby="titre-nouveautes">
        <div class="flex flex-col items-center gap-4 text-center" data-reveal>
            <p class="eyebrow">Arrivages</p>
            <h2 id="titre-nouveautes" class="display-title display-md">Nouveautés</h2>
        </div>
        @if ($latest->isNotEmpty())
            <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-14 sm:gap-x-6 lg:grid-cols-4">
                @foreach ($latest as $product)
                    <div class="flex" data-reveal style="--reveal-delay: {{ ($loop->index % 4) * 120 }}ms">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-8 text-center text-neutral-600 dark:text-neutral-400">Le catalogue arrive très bientôt. En attendant, écrivez-nous sur WhatsApp.</p>
        @endif
    </section>
    @endif

    {{-- Vidéos --}}
    <section class="bg-ink text-white">
        <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 px-6 py-24 text-center sm:py-28" data-reveal>
            <p class="eyebrow text-neutral-400">En mouvement</p>
            <h2 class="display-title display-md">Nos tissus en vidéo</h2>
            <p class="max-w-md leading-relaxed text-neutral-400">Reflets, tombé, finitions&nbsp;: chaque arrivage est présenté en vidéo.</p>
            <a href="{{ route('videos') }}" class="btn-light mt-2">Voir les vidéos</a>
        </div>
    </section>

    {{-- Visite --}}
    <section class="mx-auto flex max-w-3xl flex-col items-center gap-6 px-6 py-24 text-center sm:py-32" aria-labelledby="titre-visite" data-reveal>
        <p class="eyebrow eyebrow-rule">La boutique</p>
        <h2 id="titre-visite" class="display-title display-md">Venez toucher nos tissus</h2>
        @if (! empty($shop['address']))
            <p class="max-w-md leading-relaxed text-neutral-600 dark:text-neutral-300">@fr($shop['address'])</p>
        @endif
        @if (! empty($shop['opening_hours']))
            <p class="text-sm whitespace-pre-line text-muted dark:text-neutral-400">@fr($shop['opening_hours'])</p>
        @endif
        <div class="mt-4 flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-outline">Itinéraire</a>
            @if ($firstPhone)
                <a href="tel:{{ \App\Support\PhoneNumber::normalize($firstPhone) }}" class="btn-solid">Appeler</a>
            @endif
        </div>
    </section>
</x-layouts.app>
