<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Videos\VideoResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

/**
 * Tableau de bord du vendeur : raccourcis, chiffres clés, commandes WhatsApp et produits phares.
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

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('newProduct')
                ->label('Ajouter un produit')
                ->icon(Heroicon::OutlinedPlus)
                ->url(ProductResource::getUrl('create')),
            Action::make('videos')
                ->label('Vidéos')
                ->icon(Heroicon::OutlinedFilm)
                ->color('gray')
                ->url(VideoResource::getUrl('index')),
            Action::make('site')
                ->label('Voir le site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('home'), shouldOpenInNewTab: true),
        ];
    }
}
