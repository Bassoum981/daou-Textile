<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Tables\ProductsTable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ProductsTable::toggleStatusAction(),
            ProductsTable::archiveAction(),
            ProductsTable::unarchiveAction(),
            DeleteAction::make()
                ->modalDescription('Suppression définitive, photos comprises. Préférez « Archiver » pour simplement retirer le produit du site.'),
        ];
    }
}
