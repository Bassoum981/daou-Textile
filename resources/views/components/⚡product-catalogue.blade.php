<?php

use App\Data\CatalogueFilters;
use App\Enums\CatalogueSort;
use App\Repositories\Contracts\ProductRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Grille du catalogue (F02) avec recherche (F05), filtres et tri. Les filtres sont reflétés dans l'URL
 * pour qu'un lien partagé sur WhatsApp ouvre la même sélection.
 */
new class extends Component {
    use WithPagination;

    public const int PER_PAGE = 12;

    private const int SEARCH_MAX_LENGTH = 100;

    #[Locked]
    public ?int $categoryId = null;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'tri', except: 'recent')]
    public string $sort = 'recent';

    #[Url(as: 'dispo', except: false)]
    public bool $availableOnly = false;

    #[Url(as: 'min', except: null)]
    public ?int $minPrice = null;

    #[Url(as: 'max', except: null)]
    public ?int $maxPrice = null;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'sort', 'availableOnly', 'minPrice', 'maxPrice'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'sort', 'availableOnly', 'minPrice', 'maxPrice');
        $this->resetPage();
    }

    public function hasActiveFilters(): bool
    {
        return $this->search !== '' || $this->availableOnly || $this->minPrice !== null || $this->maxPrice !== null;
    }

    /**
     * @return array<string, string>
     */
    public function sortOptions(): array
    {
        return collect(CatalogueSort::cases())->mapWithKeys(fn (CatalogueSort $sort) => [$sort->value => $sort->label()])->all();
    }

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return app(ProductRepository::class)->paginateCatalogue($this->filters(), self::PER_PAGE);
    }

    /**
     * Les valeurs venant de l'URL sont nettoyées ici plutôt que rejetées : un lien abîmé affiche le catalogue.
     */
    private function filters(): CatalogueFilters
    {
        $min = $this->minPrice !== null ? max(0, $this->minPrice) : null;
        $max = $this->maxPrice !== null ? max(0, $this->maxPrice) : null;

        if ($min !== null && $max !== null && $min > $max) {
            [$min, $max] = [$max, $min];
        }

        return new CatalogueFilters(
            categoryId: $this->categoryId,
            search: mb_substr(trim($this->search), 0, self::SEARCH_MAX_LENGTH) ?: null,
            minPrice: $min,
            maxPrice: $max,
            availableOnly: $this->availableOnly,
            sort: CatalogueSort::tryFrom($this->sort) ?? CatalogueSort::Newest,
        );
    }
};
?>

<div x-data="{ refine: @js($this->hasActiveFilters() && ($minPrice !== null || $maxPrice !== null || $availableOnly)) }">
    {{-- Recherche, tri et bouton « Affiner » --}}
    <form wire:submit.prevent role="search" class="border-y border-neutral-200 dark:border-neutral-800">
        <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:gap-10">
            <div class="relative flex-1">
                <label for="recherche-catalogue" class="sr-only">Rechercher</label>
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted" aria-hidden="true" />
                <input
                    id="recherche-catalogue"
                    type="search"
                    wire:model.live.debounce.400ms="search"
                    maxlength="100"
                    placeholder="Tissu, couleur, référence…"
                    class="w-full rounded-none border border-neutral-300 bg-transparent py-3 pr-11 pl-10 text-sm text-ink transition placeholder:text-neutral-400 focus:border-ink focus:ring-0 focus:outline-none dark:border-neutral-700 dark:text-white dark:focus:border-white [&::-webkit-search-cancel-button]:hidden"
                >
                @if ($search !== '')
                    <button type="button" wire:click="$set('search', '')" class="absolute top-1/2 right-1 flex size-10 -translate-y-1/2 items-center justify-center text-neutral-500 transition hover:text-ink dark:hover:text-white" aria-label="Effacer la recherche">
                        <x-heroicon-o-x-mark class="size-4" aria-hidden="true" />
                    </button>
                @endif
            </div>

            <div class="flex items-center justify-between gap-8">
                <label class="flex items-center gap-3">
                    <span class="field-label">Trier</span>
                    <select wire:model.live="sort" class="field w-auto border-b-0 py-2 pr-8 text-sm">
                        @foreach ($this->sortOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <button type="button" x-on:click="refine = ! refine" class="link-luxe shrink-0" x-bind:aria-expanded="refine" aria-controls="affiner">
                    Affiner
                    <span class="transition duration-500" x-bind:class="refine && 'rotate-45'" aria-hidden="true">+</span>
                </button>
            </div>
        </div>

        <div id="affiner" x-show="refine" x-collapse.duration.500ms x-cloak class="grid gap-6 border-t border-neutral-200 py-6 sm:grid-cols-3 sm:items-end dark:border-neutral-800">
            <label class="grid gap-1">
                <span class="field-label">Prix minimum (F CFA)</span>
                <input type="number" inputmode="numeric" min="0" step="500" wire:model.blur="minPrice" class="field">
            </label>
            <label class="grid gap-1">
                <span class="field-label">Prix maximum (F CFA)</span>
                <input type="number" inputmode="numeric" min="0" step="500" wire:model.blur="maxPrice" class="field">
            </label>
            <label class="flex items-center gap-3 py-3">
                <input type="checkbox" wire:model.live="availableOnly" class="size-4 accent-ink dark:accent-white">
                <span class="text-sm">Disponibles uniquement</span>
            </label>
        </div>
    </form>

    {{-- Résumé --}}
    <div class="mt-6 flex flex-wrap items-center justify-between gap-2 caps text-muted dark:text-neutral-400" aria-live="polite">
        <p>{{ trans_choice(':count pièce|:count pièces', $this->products->total()) }}</p>
        @if ($this->hasActiveFilters())
            <button type="button" wire:click="resetFilters" class="text-ink underline underline-offset-4 dark:text-white">Effacer les filtres</button>
        @endif
    </div>

    {{-- Grille --}}
    <h2 class="sr-only">Pièces de la collection</h2>
    <div class="mt-10 transition duration-500 ease-(--ease-luxe)" wire:loading.class="pointer-events-none opacity-40 blur-[1px]">
        @if ($this->products->isNotEmpty())
            <div class="grid grid-cols-2 gap-x-4 gap-y-14 sm:gap-x-6 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($this->products as $product)
                    <div wire:key="product-{{ $product->id }}" class="card-in flex" style="--card-index: {{ $loop->index % 8 }}">
                        <x-product-card :product="$product" :eager="$loop->index < 2" />
                    </div>
                @endforeach
            </div>

            <div class="mt-16">
                {{ $this->products->links('components.catalogue-pagination') }}
            </div>
        @else
            <div class="mx-auto flex max-w-md flex-col items-center gap-4 py-20 text-center">
                <p class="display-title display-sm">Aucun tissu ne correspond</p>
                <p class="text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">Essayez d'autres mots ou demandez-nous directement sur WhatsApp&nbsp;: nous avons souvent des arrivages non encore en ligne.</p>
                @if ($this->hasActiveFilters())
                    <button type="button" wire:click="resetFilters" class="btn-outline mt-4">Effacer les filtres</button>
                @endif
            </div>
        @endif
    </div>
</div>
