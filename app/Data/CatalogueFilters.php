<?php

namespace App\Data;

use App\Enums\CatalogueSort;

/**
 * Critères du catalogue public (F02 / F05).
 */
final readonly class CatalogueFilters
{
    public function __construct(
        public ?int $categoryId = null,
        public ?string $search = null,
        public ?int $minPrice = null,
        public ?int $maxPrice = null,
        public bool $availableOnly = false,
        public CatalogueSort $sort = CatalogueSort::Newest,
    ) {}

    public function hasPriceRange(): bool
    {
        return $this->minPrice !== null || $this->maxPrice !== null;
    }
}
