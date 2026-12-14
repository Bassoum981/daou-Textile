<?php

namespace App\Repositories\Eloquent;

use App\Data\CatalogueFilters;
use App\Enums\CatalogueSort;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepository;
use App\Support\CatalogCache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Le cache ne contient que des identifiants (cache.serializable_classes = false interdit de
 * désérialiser des modèles) : la sélection est mise en cache, puis les produits sont
 * rechargés par clé primaire avec leurs relations.
 */
class EloquentProductRepository implements ProductRepository
{
    public function __construct(private readonly CatalogCache $cache) {}

    public function featured(int $limit): Collection
    {
        return $this->findInOrder($this->cache->remember(
            "products.featured.{$limit}",
            fn (): array => Product::query()->visible()->featured()->latest()->limit($limit)->pluck('id')->all(),
        ));
    }

    public function latest(int $limit): Collection
    {
        return $this->findInOrder($this->cache->remember(
            "products.latest.{$limit}",
            fn (): array => Product::query()->visible()->latest()->limit($limit)->pluck('id')->all(),
        ));
    }

    public function paginateCatalogue(CatalogueFilters $filters, int $perPage): LengthAwarePaginator
    {
        $query = Product::query()
            ->visible()
            ->with(['category', 'media'])
            ->when($filters->categoryId, fn (Builder $query, int $id) => $query->where('category_id', $id))
            ->when($filters->availableOnly, fn (Builder $query) => $query->available())
            ->when(filled($filters->search), fn (Builder $query) => $this->applySearch($query, (string) $filters->search))
            ->when($filters->hasPriceRange(), fn (Builder $query) => $query->whereNotNull('price'))
            ->when($filters->minPrice !== null, fn (Builder $query) => $query->where('price', '>=', $filters->minPrice))
            ->when($filters->maxPrice !== null, fn (Builder $query) => $query->where('price', '<=', $filters->maxPrice));

        $this->applySort($query, $filters->sort);

        return $query->paginate($perPage);
    }

    public function categoryCovers(): array
    {
        /** @var array<int, int> $mediaIds identifiant de catégorie => identifiant de photo */
        $mediaIds = $this->cache->remember('categories.covers', fn (): array => Product::query()
            ->visible()
            ->whereHas('media', fn (Builder $query) => $query->where('collection_name', Product::IMAGES_COLLECTION))
            ->with(['media' => fn ($query) => $query->where('collection_name', Product::IMAGES_COLLECTION)->orderBy('order_column')])
            ->orderByDesc('is_featured')
            ->latest()
            ->get()
            ->unique('category_id')
            ->mapWithKeys(fn (Product $product): array => [$product->category_id => $product->media->first()->id])
            ->all());

        $media = Media::query()->whereKey($mediaIds)->get()->keyBy('id');

        return collect($mediaIds)
            ->map(fn (int $mediaId): ?Media => $media->get($mediaId))
            ->filter()
            ->all();
    }

    public function findVisibleBySlug(string $slug): ?Product
    {
        $id = $this->cache->remember(
            "products.slug.{$slug}",
            fn (): ?int => Product::query()->visible()->where('slug', $slug)->value('id'),
        );

        return $id === null ? null : Product::query()->with(['category', 'media'])->find($id);
    }

    public function related(Product $product, int $limit): Collection
    {
        return $this->findInOrder($this->cache->remember(
            "products.related.{$product->id}.{$limit}",
            fn (): array => Product::query()
                ->visible()
                ->whereKeyNot($product->id)
                // Même collection d'abord, puis les autres pour toujours proposer une suite.
                ->orderByRaw('category_id = ? desc', [$product->category_id])
                ->orderByRaw('status = ? desc', [ProductStatus::Available->value])
                ->latest()
                ->limit($limit)
                ->pluck('id')
                ->all(),
        ));
    }

    /**
     * Incrément direct en base : ne déclenche pas d'événement Eloquent, donc n'invalide pas le cache.
     */
    public function recordView(Product $product): void
    {
        Product::query()->whereKey($product->id)->increment('views_count');
    }

    /**
     * @param  Builder<Product>  $query
     */
    private function applySearch(Builder $query, string $search): void
    {
        $terms = collect(preg_split('/\s+/', trim($search)) ?: [])
            ->filter()
            ->take(5)
            ->map(fn (string $term): string => '%'.addcslashes($term, '%_\\').'%');

        foreach ($terms as $term) {
            $query->where(fn (Builder $query) => $query
                ->where('name', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhere('reference', 'like', $term));
        }
    }

    /**
     * @param  Builder<Product>  $query
     */
    private function applySort(Builder $query, CatalogueSort $sort): void
    {
        match ($sort) {
            CatalogueSort::Newest => $query->latest()->orderByDesc('id'),
            // « Prix sur demande » (null) toujours en fin de liste.
            CatalogueSort::PriceAsc => $query->orderByRaw('price is null')->orderBy('price')->orderBy('name'),
            CatalogueSort::PriceDesc => $query->orderByRaw('price is null')->orderByDesc('price')->orderBy('name'),
            CatalogueSort::Name => $query->orderBy('name'),
        };
    }

    /**
     * @param  list<int>  $ids
     * @return Collection<int, Product>
     */
    private function findInOrder(array $ids): Collection
    {
        if ($ids === []) {
            return new Collection;
        }

        $products = Product::query()
            ->with(['category', 'media'])
            ->whereKey($ids)
            ->get()
            ->keyBy('id');

        return new Collection(array_values(array_filter(array_map(fn (int $id) => $products->get($id), $ids))));
    }
}
