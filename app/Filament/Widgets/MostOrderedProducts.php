<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Support\ShopStatistics;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * Les 5 produits les plus commandés : clics « Commander sur WhatsApp » des 30 derniers jours.
 */
class MostOrderedProducts extends TableWidget
{
    private const int LIMIT = 5;

    private const int DAYS = 30;

    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Produits les plus commandés')
            ->description('Clics WhatsApp, 30 derniers jours')
            ->query(fn () => app(ShopStatistics::class)->mostOrderedQuery(self::DAYS)->limit(self::LIMIT))
            ->paginated(false)
            ->recordUrl(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Pas encore de commande')
            ->emptyStateDescription('Chaque clic sur « Commander sur WhatsApp » sera compté ici.')
            ->columns([
                SpatieMediaLibraryImageColumn::make('images')
                    ->label('')
                    ->collection(Product::IMAGES_COLLECTION)
                    ->conversion('thumb')
                    ->limit(1)
                    ->imageHeight(44),
                TextColumn::make('name')
                    ->label('Produit')
                    ->description(fn (Product $record): string => $record->category->name)
                    ->weight('semibold'),
                TextColumn::make('recent_clicks_count')
                    ->label('Clics')
                    ->numeric(locale: 'fr')
                    ->alignEnd(),
            ]);
    }
}
