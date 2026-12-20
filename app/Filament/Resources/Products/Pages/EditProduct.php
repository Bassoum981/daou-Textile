<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToList')
                ->label('Retour à la liste')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
            ProductsTable::viewOnSiteAction(),
            ProductsTable::toggleStatusAction(),
            ProductsTable::archiveAction(),
            ProductsTable::unarchiveAction(),
            DeleteAction::make()
                ->label('Supprimer définitivement')
                ->modalHeading('Supprimer définitivement ce produit ?')
                ->modalDescription('Le produit et ses photos seront effacés pour toujours. Pour le cacher seulement, utilisez plutôt « Retirer du site ».'),
        ];
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->label('Enregistrer les modifications');
    }

    /**
     * Confirmation avec un lien direct vers la fiche publique, pour vérifier le résultat.
     */
    protected function getSavedNotification(): ?Notification
    {
        /** @var Product $product */
        $product = $this->getRecord();

        return Notification::make()
            ->success()
            ->title('Modifications enregistrées')
            ->body($product->isPubliclyVisible() ? 'Elles sont déjà visibles sur le site.' : 'Ce produit n\'est pas visible sur le site pour le moment.')
            ->actions($product->isPubliclyVisible() ? [
                Action::make('viewOnSite')
                    ->label('Voir sur le site')
                    ->url(route('products.show', $product->slug), shouldOpenInNewTab: true),
            ] : []);
    }
}
