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
 * Les 5 produits les plus consultés sur le site (une vue par visiteur et par session).
 */
class MostViewedProducts extends TableWidget
{
    private const int LIMIT = 5;

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Produits les plus vus')
            ->query(fn () => app(ShopStatistics::class)->mostViewedQuery()->limit(self::LIMIT))
            ->paginated(false)
            ->recordUrl(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Pas encore de visite')
            ->emptyStateDescription('Les produits consultés sur le site apparaîtront ici.')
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
                TextColumn::make('views_count')
                    ->label('Vues')
                    ->numeric(locale: 'fr')
                    ->alignEnd(),
            ]);
    }
}
