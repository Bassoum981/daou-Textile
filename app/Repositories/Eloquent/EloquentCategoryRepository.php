<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepository;
use App\Support\CatalogCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Le cache contient les attributs bruts (tableaux), réhydratés en modèles à la lecture.
 */
class EloquentCategoryRepository implements CategoryRepository
{
    public function __construct(private readonly CatalogCache $cache) {}

    public function activeWithProductCount(): Collection
    {
        $rows = $this->cache->remember(
            'categories.active',
            fn (): array => Category::query()
                ->active()
                ->ordered()
                ->withCount(['products as visible_products_count' => fn (Builder $query) => $query->whereNull('archived_at')])
                ->get()
                ->map(fn (Category $category): array => $category->getAttributes())
                ->all(),
        );

        return Category::hydrate($rows);
    }

    public function findActiveBySlug(string $slug): ?Category
    {
        return $this->activeWithProductCount()->firstWhere('slug', $slug);
    }
}
