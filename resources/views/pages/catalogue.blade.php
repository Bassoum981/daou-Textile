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
    $tabClass = 'shrink-0 border-b pb-2 text-[0.68rem] font-medium tracking-[0.22em] uppercase whitespace-nowrap transition duration-500';
@endphp

<x-layouts.app :title="$title" :description="$description" :canonical="$category ? route('catalogue.category', $category->slug) : route('catalogue.index')">
    <x-page-header
        :title="$title"
        :eyebrow="$category ? 'Collection' : 'Daou Textile'"
        :breadcrumb="$breadcrumb"
        intro="Bazin riche, coton, broderies et prêt-à-porter. Chaque pièce se commande sur WhatsApp."
    />

    {{-- Catégories : vrais liens (URL propre et indexable par catégorie) --}}
    <nav class="mx-auto max-w-[90rem] overflow-x-auto px-6 [scrollbar-width:none] sm:px-8" aria-label="Collections">
        <ul class="mx-auto flex w-max gap-8">
            <li>
                <a href="{{ route('catalogue.index') }}" @class([
                    $tabClass,
                    'border-ink text-ink dark:border-white dark:text-white' => ! $category,
                    'border-transparent text-neutral-500 hover:text-ink dark:text-neutral-400 dark:hover:text-white' => $category,
                ]) @if (! $category) aria-current="page" @endif>Tout</a>
            </li>
            @foreach ($categories as $item)
                <li>
                    <a href="{{ route('catalogue.category', $item->slug) }}" @class([
                        $tabClass,
                        'border-ink text-ink dark:border-white dark:text-white' => $category?->is($item),
                        'border-transparent text-neutral-500 hover:text-ink dark:text-neutral-400 dark:hover:text-white' => ! $category?->is($item),
                    ]) @if ($category?->is($item)) aria-current="page" @endif>
                        {{ $item->name }} ({{ $item->visible_products_count }})
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mx-auto max-w-[90rem] px-6 pt-10 pb-24 sm:px-8 sm:pb-32">
        <livewire:product-catalogue :category-id="$category?->id" />
    </div>
</x-layouts.app>
