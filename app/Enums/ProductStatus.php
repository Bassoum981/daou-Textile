<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProductStatus: string implements HasColor, HasLabel
{
    case Available = 'available';
    case SoldOut = 'sold_out';

    public function getLabel(): string
    {
        return match ($this) {
            self::Available => 'Disponible',
            self::SoldOut => 'Épuisé',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Available => 'success',
            self::SoldOut => 'gray',
        };
    }
}
