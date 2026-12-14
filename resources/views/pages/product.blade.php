@php
    /** @var \App\Models\Product $product */
    $images = $product->getMedia(\App\Models\Product::IMAGES_COLLECTION);
    $url = route('products.show', $product->slug);
    $mediaUrl = fn ($media, string $conversion) => $media->hasGeneratedConversion($conversion) ? $media->getFullUrl($conversion) : $media->getFullUrl();
    $cover = $images->first();
    $description = \Illuminate\Support\Str::limit(
        trim(strip_tags($product->description ?? '')) ?: "{$product->name} — {$product->category->name} chez Daou Textile, Grand Marché de Bamako. {$product->formattedPrice()}. Commande sur WhatsApp.",
        160,
    );
    $deliveryText = $shop['delivery_text'] ?? null;

    $structured = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'sku' => $product->reference,
        'description' => $product->description ?: $description,
        'category' => $product->category->name,
        'brand' => ['@type' => 'Brand', 'name' => 'Daou Textile'],
        'image' => $images->map(fn ($media) => $mediaUrl($media, 'large'))->all() ?: null,
        'url' => $url,
        // Prix « sur demande » : pas d'offre chiffrée (Google exige un prix dans une Offer).
        'offers' => $product->isPriceOnRequest() ? null : [
            '@type' => 'Offer',
            'price' => $product->price,
            'priceCurrency' => 'XOF',
            'availability' => $product->isAvailable() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url' => $url,
            'seller' => ['@type' => 'Organization', 'name' => 'Daou Textile'],
        ],
    ]);
@endphp

<x-layouts.app
    :title="$product->name"
    :description="$description"
    :canonical="$url"
    og-type="product"
    :image="$cover ? $mediaUrl($cover, 'medium') : null"
    :image-width="$cover && $cover->hasGeneratedConversion('medium') ? 800 : null"
    :image-height="$cover && $cover->hasGeneratedConversion('medium') ? 1000 : null"
    :image-alt="$product->name.' — '.$product->category->name.', Daou Textile'"
>
    <x-slot:head>
        @unless ($product->isPriceOnRequest())
            <meta property="product:price:amount" content="{{ $product->price }}">
            <meta property="product:price:currency" content="XOF">
        @endunless
        <script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </x-slot:head>

    <div class="mx-auto max-w-[90rem] lg:grid lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-16 lg:px-8 lg:pt-10">
        {{-- Galerie : défilement au doigt sur mobile ; grande photo, flèches et vignettes sur grand écran --}}
        <section aria-label="Photos du produit" class="min-w-0" data-gallery-root>
            @if ($images->isNotEmpty())
                <div class="relative">
                    <div class="flex snap-x snap-mandatory overflow-x-auto [scrollbar-width:none]" data-gallery="#photo-courante">
                        @foreach ($images as $media)
                            <button
                                type="button"
                                id="photo-{{ $loop->iteration }}"
                                class="group relative w-full shrink-0 snap-center cursor-zoom-in"
                                data-zoom-index="{{ $loop->index }}"
                                aria-label="Agrandir la photo {{ $loop->iteration }}"
                            >
                                <x-product-image :media="$media" :alt="$product->name.' — photo '.$loop->iteration" sizes="(min-width: 1024px) 55vw, 100vw" :eager="$loop->first" :data-vt-product-photo="$loop->first" />
                            </button>
                        @endforeach
                    </div>

                    @if ($images->count() > 1)
                        <p class="pointer-events-none absolute right-4 bottom-4 bg-white/90 px-3 py-1.5 caps text-ink" aria-hidden="true">
                            <span id="photo-courante">1</span> / {{ $images->count() }}
                        </p>
                        <button type="button" class="absolute top-1/2 left-4 hidden size-11 -translate-y-1/2 items-center justify-center bg-white/90 text-ink transition hover:bg-white disabled:opacity-0 lg:flex" data-gallery-prev aria-label="Photo précédente" disabled>
                            <x-heroicon-o-chevron-left class="size-5" aria-hidden="true" />
                        </button>
                        <button type="button" class="absolute top-1/2 right-4 hidden size-11 -translate-y-1/2 items-center justify-center bg-white/90 text-ink transition hover:bg-white disabled:opacity-0 lg:flex" data-gallery-next aria-label="Photo suivante">
                            <x-heroicon-o-chevron-right class="size-5" aria-hidden="true" />
                        </button>
                    @endif
                </div>

                @if ($images->count() > 1)
                    <div class="mt-4 hidden grid-cols-6 gap-3 lg:grid">
                        @foreach ($images as $media)
                            <button
                                type="button"
                                data-gallery-thumb="{{ $loop->index }}"
                                @if ($loop->first) aria-current="true" @endif
                                class="opacity-60 ring-offset-2 ring-offset-paper transition hover:opacity-100 aria-[current]:opacity-100 aria-[current]:ring-2 aria-[current]:ring-brand dark:ring-offset-ink"
                                aria-label="Voir la photo {{ $loop->iteration }}"
                            >
                                <x-product-image :media="$media" alt="" sizes="8vw" />
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <x-product-image :alt="$product->name" />
            @endif
        </section>

        {{-- Informations et commande --}}
        <section class="px-6 pt-10 pb-20 lg:sticky lg:top-28 lg:self-start lg:px-0 lg:pt-4" aria-labelledby="titre-produit">
            <x-breadcrumb class="[&_ol]:justify-start" :items="[
                ['label' => 'Accueil', 'url' => route('home')],
                ['label' => 'Collections', 'url' => route('catalogue.index')],
                ['label' => $product->category->name, 'url' => route('catalogue.category', $product->category->slug)],
                ['label' => $product->name, 'url' => null],
            ]" />

            <div class="mt-10 space-y-4">
                <p class="eyebrow eyebrow-rule">{{ $product->category->name }}</p>
                <h1 id="titre-produit" class="display-title display-md">{{ $product->name }}</h1>
                <p @class(['price text-xl', 'text-muted italic dark:text-neutral-400' => $product->isPriceOnRequest()])>{{ $product->formattedPrice() }}</p>
                <p class="flex items-center gap-4 caps text-muted dark:text-neutral-400">
                    <span>Réf. {{ $product->reference }}</span>
                    <span class="flex items-center gap-2">
                        <span @class(['size-1.5 rounded-full', 'bg-emerald-600' => $product->isAvailable(), 'bg-neutral-400' => ! $product->isAvailable()]) aria-hidden="true"></span>
                        {{ $product->status->getLabel() }}
                    </span>
                </p>
            </div>

            {{-- Formulaire de commande : GET simple vers /commander, aucun JavaScript requis --}}
            <form id="commande" method="GET" action="{{ route('whatsapp.order', ['product' => $product]) }}" class="mt-10 space-y-8">
                <input type="hidden" name="source" value="product_page">

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <label for="quantite" class="field-label">Quantité ({{ $product->unit->perUnitLabel() }}s)</label>
                        {{-- Boutons − / + affichés seulement avec JavaScript ; sinon le champ seul suffit --}}
                        <div class="flex h-12 items-stretch border border-neutral-300 dark:border-neutral-700">
                            <button type="button" class="hidden w-12 shrink-0 items-center justify-center text-lg transition hover:bg-mist [.js_&]:flex dark:hover:bg-neutral-900" data-step="-1" data-step-target="quantite" aria-label="Diminuer la quantité">−</button>
                            <input id="quantite" type="number" name="quantity" min="1" max="1000" value="{{ $product->unit === \App\Enums\ProductUnit::Meter ? 3 : 1 }}" inputmode="numeric" required class="w-full min-w-0 flex-1 border-0 bg-transparent text-center text-base focus:ring-0 focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                            <button type="button" class="hidden w-12 shrink-0 items-center justify-center text-lg transition hover:bg-mist [.js_&]:flex dark:hover:bg-neutral-900" data-step="1" data-step-target="quantite" aria-label="Augmenter la quantité">+</button>
                        </div>
                    </div>

                    @if (! empty($product->colors))
                        <label class="grid gap-1">
                            <span class="field-label">Couleur</span>
                            <select name="color" class="field">
                                @foreach ($product->colors as $color)
                                    <option value="{{ $color }}">{{ $color }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif

                    @if (! empty($product->sizes))
                        <label class="grid gap-1">
                            <span class="field-label">Taille</span>
                            <select name="size" class="field">
                                @foreach ($product->sizes as $size)
                                    <option value="{{ $size }}">{{ $size }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                </div>

                <div class="space-y-4">
                    <button type="submit" class="btn-solid w-full py-5" data-order-button>
                        <x-site.whatsapp-icon class="size-5" />
                        {{ $product->isAvailable() ? 'Commander sur WhatsApp' : 'Demander la disponibilité' }}
                    </button>
                    <p class="text-center text-xs leading-relaxed text-muted dark:text-neutral-400">WhatsApp s'ouvre avec votre commande déjà écrite. Nous confirmons le prix et la disponibilité avant l'envoi.</p>
                </div>
            </form>

            {{-- Détails repliables --}}
            <div class="mt-12 divide-y divide-neutral-200 border-y border-neutral-200 dark:divide-neutral-800 dark:border-neutral-800">
                @if ($product->description)
                    <details class="group" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between py-5 caps font-medium [&::-webkit-details-marker]:hidden">
                            Description
                            <span class="text-lg transition duration-500 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="pb-6 leading-relaxed whitespace-pre-line text-neutral-700 dark:text-neutral-300">@fr($product->description)</div>
                    </details>
                @endif
                @if ($deliveryText)
                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-center justify-between py-5 caps font-medium [&::-webkit-details-marker]:hidden">
                            Livraison
                            <span class="text-lg transition duration-500 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="space-y-3 pb-6 text-sm leading-relaxed text-neutral-700 dark:text-neutral-300">
                            <p class="whitespace-pre-line">@fr($deliveryText)</p>
                            <a href="{{ route('delivery') }}" class="link-luxe">Zones et délais</a>
                        </div>
                    </details>
                @endif
            </div>
        </section>
    </div>

    @if ($related->isNotEmpty())
        <section class="mx-auto max-w-[90rem] px-6 py-24 sm:px-8 sm:py-32" aria-labelledby="titre-similaires">
            <div class="flex flex-col items-center gap-4 text-center" data-reveal>
                <p class="eyebrow">{{ $related->contains(fn ($item) => $item->category_id === $product->category_id) ? 'Dans la même collection' : 'À découvrir' }}</p>
                <h2 id="titre-similaires" class="display-title display-md">Vous aimerez aussi</h2>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-14 sm:gap-x-6 lg:grid-cols-4">
                @foreach ($related as $item)
                    <div class="flex" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <x-product-card :product="$item" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Barre de commande mobile : visible quand le bouton principal est hors de l'écran (resources/js/app.js) --}}
    <div class="order-bar fixed inset-x-0 bottom-0 z-30 hidden translate-y-full border-t border-neutral-200 bg-white/95 px-4 py-3 transition-transform duration-500 ease-(--ease-luxe) lg:hidden dark:border-neutral-800 dark:bg-ink/95" data-order-bar>
        <div class="flex items-center gap-4">
            <div class="min-w-0 flex-1">
                <p class="truncate font-display text-sm font-semibold tracking-[0.03em]">{{ $product->name }}</p>
                <p class="price text-xs text-muted dark:text-neutral-400">{{ $product->formattedPrice() }}</p>
            </div>
            <button type="submit" form="commande" class="btn-solid shrink-0 px-5 py-3.5">
                <x-site.whatsapp-icon class="size-4" />
                {{ $product->isAvailable() ? 'Commander' : 'Disponibilité' }}
            </button>
        </div>
    </div>

    {{-- Visionneuse plein écran : glisser entre les photos (resources/js/app.js) --}}
    @if ($images->isNotEmpty())
        <dialog id="zoom" class="m-0 h-dvh max-h-none w-screen max-w-none bg-ink p-0 text-white backdrop:bg-ink" aria-label="Photos agrandies">
            <div class="flex h-full snap-x snap-mandatory overflow-x-auto [scrollbar-width:none]" data-zoom-track>
                @foreach ($images as $media)
                    <figure class="flex h-full w-full shrink-0 snap-center items-center justify-center">
                        <img src="{{ $mediaUrl($media, 'large') }}" alt="{{ $product->name }} — photo {{ $loop->iteration }}" loading="lazy" decoding="async" class="max-h-full max-w-full object-contain">
                    </figure>
                @endforeach
            </div>
            <p class="fixed bottom-6 left-1/2 -translate-x-1/2 caps" aria-hidden="true">
                <span data-zoom-counter>1</span> / {{ $images->count() }}
            </p>
            <form method="dialog" class="fixed top-4 right-4">
                <button class="flex size-11 items-center justify-center text-white" aria-label="Fermer">
                    <x-heroicon-o-x-mark class="size-7" aria-hidden="true" />
                </button>
            </form>
        </dialog>
    @endif
</x-layouts.app>
