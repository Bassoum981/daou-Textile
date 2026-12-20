<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /** Un seul bouton d'enregistrement : « Créer et créer un autre » prêtait à confusion. */
    protected static bool $canCreateAnother = false;

    public function getTitle(): string
    {
        return 'Nouveau produit';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Enregistrer le produit');
    }

    /**
     * Confirmation avec un lien direct vers la nouvelle fiche publique.
     */
    protected function getCreatedNotification(): ?Notification
    {
        /** @var Product $product */
        $product = $this->getRecord();

        return Notification::make()
            ->success()
            ->title('Produit ajouté')
            ->body('« '.$product->name.' » est en ligne. Les photos sont prêtes dans quelques secondes.')
            ->actions($product->isPubliclyVisible() ? [
                Action::make('viewOnSite')
                    ->label('Voir sur le site')
                    ->url(route('products.show', $product->slug), shouldOpenInNewTab: true),
            ] : []);
    }

    /**
     * Retour à la liste après création : le vendeur enchaîne les ajouts.
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
