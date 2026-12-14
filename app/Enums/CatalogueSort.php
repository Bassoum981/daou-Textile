<?php

namespace App\Enums;

enum CatalogueSort: string
{
    case Newest = 'recent';
    case PriceAsc = 'prix-croissant';
    case PriceDesc = 'prix-decroissant';
    case Name = 'nom';

    public function label(): string
    {
        return match ($this) {
            self::Newest => 'Nouveautés',
            self::PriceAsc => 'Prix croissant',
            self::PriceDesc => 'Prix décroissant',
            self::Name => 'Nom (A → Z)',
        };
    }
}
