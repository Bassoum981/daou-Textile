<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProductUnit: string implements HasLabel
{
    case Meter = 'meter';
    case Piece = 'piece';
    case Lot = 'lot';

    public function getLabel(): string
    {
        return match ($this) {
            self::Meter => 'Mètre',
            self::Piece => 'Pièce',
            self::Lot => 'Lot',
        };
    }

    /**
     * Libellé court affiché après un prix (« 7 000 F CFA / mètre »).
     */
    public function perUnitLabel(): string
    {
        return match ($this) {
            self::Meter => 'mètre',
            self::Piece => 'pièce',
            self::Lot => 'lot',
        };
    }
}
