<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepository
{
    /**
     * Catégories actives dans l'ordre défini dans l'admin, avec le nombre de produits visibles (visible_products_count).
     *
     * @return Collection<int, Category>
     */
    public function activeWithProductCount(): Collection;

    public function findActiveBySlug(string $slug): ?Category;
}
