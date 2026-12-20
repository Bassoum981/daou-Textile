<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

/**
 * Tableau de bord du vendeur : grandes tuiles des gestes du quotidien (QuickActions), puis chiffres clés,
 * commandes WhatsApp et produits phares.
 */
class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Tableau de bord';

    /**
     * @return array<string, int>
     */
    public function getColumns(): int|array
    {
        return ['default' => 1, 'md' => 2];
    }
}
