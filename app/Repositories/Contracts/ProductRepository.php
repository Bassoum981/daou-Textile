<?php

namespace App\Repositories\Contracts;

use App\Data\CatalogueFilters;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

interface ProductRepository
{
    /**
     * Produits mis en avant et visibles, avec catégorie et photos chargées.
     *
     * @return Collection<int, Product>
     */
    public function featured(int $limit): Collection;

    /**
     * Derniers produits visibles ajoutés, avec catégorie et photos chargées.
     *
     * @return Collection<int, Product>
     */
    public function latest(int $limit): Collection;

    /**
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginateCatalogue(CatalogueFilters $filters, int $perPage): LengthAwarePaginator;

    /**
     * Produit visible sur le site (non archivé, catégorie active), ou null.
     */
    public function findVisibleBySlug(string $slug): ?Product;

    /**
     * Autres produits visibles : même catégorie d'abord, puis les autres ; disponibles en premier.
     *
     * @return Collection<int, Product>
     */
    public function related(Product $product, int $limit): Collection;

    /**
     * Photo de couverture de chaque catégorie : celle du produit visible le plus récent
     * qui a une photo (mis en avant en priorité). Les catégories sans photo sont absentes.
     *
     * @return array<int, Media> photo indexée par identifiant de catégorie
     */
    public function categoryCovers(): array;

    public function recordView(Product $product): void;
}
