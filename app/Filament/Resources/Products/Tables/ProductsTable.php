<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\ProductStatus;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Liste empilée sur mobile (photo, nom, prix, statut) : toucher un produit ouvre sa fiche ;
 * actions visibles en toutes lettres (épuisé, voir sur le site, modifier, retirer du site).
 */
class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Split::make([
                    SpatieMediaLibraryImageColumn::make('images')
                        ->label('Photo')
                        ->collection(Product::IMAGES_COLLECTION)
                        ->conversion('thumb')
                        ->limit(1)
                        ->imageHeight(64)
                        ->grow(false),
                    Stack::make([
                        TextColumn::make('name')
                            ->label('Nom')
                            ->weight(FontWeight::SemiBold)
                            ->searchable(),
                        TextColumn::make('reference')
                            ->label('Référence')
                            ->color('gray')
                            ->searchable(),
                        TextColumn::make('category.name')
                            ->label('Catégorie')
                            ->color('gray'),
                    ]),
                    Stack::make([
                        TextColumn::make('price')
                            ->label('Prix')
                            ->state(fn (Product $record): string => $record->formattedPrice())
                            ->sortable(),
                        TextColumn::make('status')
                            ->label('Disponibilité')
                            ->badge(),
                        TextColumn::make('archived_at')
                            ->label('Retiré du site')
                            ->state(fn (Product $record): ?string => $record->isArchived() ? 'Retiré du site' : null)
                            ->badge()
                            ->color('warning'),
                    ]),
                    // Statistiques (B06) : triables depuis le menu de tri de la liste.
                    Stack::make([
                        TextColumn::make('views_count')
                            ->label('Vues')
                            ->formatStateUsing(fn (int $state): string => trans_choice(':count vue|:count vues', $state))
                            ->color('gray')
                            ->size(TextSize::ExtraSmall)
                            ->sortable(),
                        TextColumn::make('whatsapp_clicks_count')
                            ->label('Clics WhatsApp')
                            ->counts('whatsappClicks')
                            ->formatStateUsing(fn (int $state): string => trans_choice(':count clic WhatsApp|:count clics WhatsApp', $state))
                            ->color('gray')
                            ->size(TextSize::ExtraSmall)
                            ->sortable(),
                    ])->visibleFrom('md'),
                ])->from('md'),
            ])
            ->searchPlaceholder('Chercher un produit par son nom')
            ->emptyStateIcon(Heroicon::OutlinedShoppingBag)
            ->emptyStateHeading('Aucun produit pour le moment')
            ->emptyStateDescription('Ajoutez votre premier tissu : quelques photos, un nom et un prix suffisent.')
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->relationship('category', 'name'),
                SelectFilter::make('status')
                    ->label('Disponibilité')
                    ->options(ProductStatus::class),
                TernaryFilter::make('archived')
                    ->label('Sur le site')
                    ->attribute('archived_at')
                    ->nullable()
                    ->placeholder('Tous les produits')
                    ->trueLabel('Retirés du site')
                    ->falseLabel('En ligne')
                    ->default(false),
            ])
            ->recordActions([
                self::toggleStatusAction(),
                self::viewOnSiteAction(),
                EditAction::make()
                    ->label('Modifier'),
                self::archiveAction(),
                self::unarchiveAction(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('archive')
                        ->label('Retirer du site')
                        ->icon(Heroicon::OutlinedArchiveBox)
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['archived_at' => now()]))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function toggleStatusAction(): Action
    {
        return Action::make('toggleStatus')
            ->label(fn (Product $record): string => $record->isAvailable() ? 'Marquer épuisé' : 'Marquer disponible')
            ->icon(fn (Product $record): Heroicon => $record->isAvailable() ? Heroicon::OutlinedNoSymbol : Heroicon::OutlinedCheckCircle)
            ->color(fn (Product $record): string => $record->isAvailable() ? 'gray' : 'success')
            ->action(fn (Product $record) => $record->update([
                'status' => $record->isAvailable() ? ProductStatus::SoldOut : ProductStatus::Available,
            ]));
    }

    /**
     * Ouvre la fiche publique du produit dans un nouvel onglet, pour vérifier une modification.
     */
    public static function viewOnSiteAction(): Action
    {
        return Action::make('viewOnSite')
            ->label('Voir sur le site')
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->url(fn (Product $record): string => route('products.show', $record->slug), shouldOpenInNewTab: true)
            ->visible(fn (Product $record): bool => $record->isPubliclyVisible());
    }

    public static function archiveAction(): Action
    {
        return Action::make('archive')
            ->label('Retirer du site')
            ->icon(Heroicon::OutlinedArchiveBox)
            ->color('gray')
            ->requiresConfirmation()
            ->modalHeading('Retirer ce produit du site ?')
            ->modalDescription('Il n\'apparaîtra plus sur le site mais reste ici : vous pourrez le remettre en ligne quand vous voulez.')
            ->modalSubmitActionLabel('Oui, retirer du site')
            ->hidden(fn (Product $record): bool => $record->isArchived())
            ->action(fn (Product $record) => $record->update(['archived_at' => now()]));
    }

    public static function unarchiveAction(): Action
    {
        return Action::make('unarchive')
            ->label('Remettre en ligne')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->visible(fn (Product $record): bool => $record->isArchived())
            ->action(fn (Product $record) => $record->update(['archived_at' => null]));
    }
}
