<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum WhatsappClickSource: string implements HasLabel
{
    case ProductPage = 'product_page';
    case ProductCard = 'product_card';
    case FloatingButton = 'floating_button';
    case HomePage = 'home_page';
    case Footer = 'footer';

    public function getLabel(): string
    {
        return match ($this) {
            self::ProductPage => 'Fiche produit',
            self::ProductCard => 'Carte produit (catalogue)',
            self::FloatingButton => 'Bouton flottant',
            self::HomePage => 'Accueil',
            self::Footer => 'Pied de page',
        };
    }
}
