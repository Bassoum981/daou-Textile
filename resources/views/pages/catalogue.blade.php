@php
    /** @var \App\Models\Category|null $category */
    $title = $category?->name ?? 'Collections';
    $description = $category
        ? "{$category->name} chez Daou Textile, Grand Marché de Bamako : prix au mètre, disponibilité et commande sur WhatsApp."
        : 'Les collections Daou Textile : bazin riche, tissus coton, tissus brodés et prêt-à-porter. Prix, disponibilité et commande sur WhatsApp.';
    $breadcrumb = array_values(array_filter([
        ['label' => 'Accueil', 'url' => route('home')],
        ['label' => 'Collections', 'url' => $category ? route('catalogue.index') : null],
        $category ? ['label' => $category->name, 'url' => null] : null,
    ]));
    $tabClass = 'block shrink-0 border-b-2 pb-2 text-[0.68rem] font-medium tracking-[0.22em] uppercase whitespace-nowrap transition duration-500';
    $activeTab = 'border-brand text-ink dark:text-white';
    $idleTab = 'border-transparent text-neutral-500 hover:border-neutral-300 hover:text-ink dark:text-neutral-400 dark:hover:border-neutral-700 dark:hover:text-white';
    // Les collections vides restent accessibles par leur URL mais ne sont pas proposées.
    $tabs = $categories->filter(fn ($item) => $item->visible_products_count > 0 || $category?->is($item));
@endphp

<x-layouts.app :title="$title" :description="$description" :canonical="$category ? route('catalogue.category', $category->slug) : route('catalogue.index')">
    <x-page-header
        :title="$title"
        :eyebrow="$category ? 'Collection' : 'Daou Textile'"
        :breadcrumb="$breadcrumb"
        intro="Bazin riche, coton, broderies et prêt-à-porter. Chaque pièce se commande sur WhatsApp."
    />

    {{-- Catégories : vrais liens (URL propre et indexable). Sur mobile, défilement latéral avec fondu sur les bords. --}}
    <nav class="mx-auto max-w-[90rem] overflow-x-auto px-6 [mask-image:linear-gradient(to_right,transparent,#000_1.5rem,#000_calc(100%-2.5rem),transparent)] [scrollbar-width:none] sm:px-8 md:[mask-image:none]" aria-label="Collections" data-tabs>
        <ul class="mx-auto flex w-max gap-8 pr-6 md:pr-0">
            <li>
                <a href="{{ route('catalogue.index') }}" @class([
                    $tabClass,
                    $activeTab => ! $category,
                    $idleTab => $category,
                ]) @if (! $category) aria-current="page" @endif>Tout</a>
            </li>
            @foreach ($tabs as $item)
                <li>
                    <a href="{{ route('catalogue.category', $item->slug) }}" @class([
                        $tabClass,
                        $activeTab => $category?->is($item),
                        $idleTab => ! $category?->is($item),
                    ]) @if ($category?->is($item)) aria-current="page" @endif>
                        {{ $item->name }} <span class="text-neutral-400 dark:text-neutral-500">{{ $item->visible_products_count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mx-auto max-w-[90rem] px-6 pt-10 pb-24 sm:px-8 sm:pb-32">
        <livewire:product-catalogue :category-id="$category?->id" />
    </div>
</x-layouts.app>
