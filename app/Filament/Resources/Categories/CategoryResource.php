<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'catégorie';

    protected static ?string $pluralModelLabel = 'catégories';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom de la catégorie')
                    ->placeholder('Ex. Bazin riche')
                    ->required()
                    ->maxLength(100),
                Toggle::make('is_active')
                    ->label('Visible sur le site')
                    ->helperText('Décochez pour cacher la catégorie et ses produits sans rien supprimer.')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable(),
                TextColumn::make('products_count')
                    ->label('Produits')
                    ->counts('products'),
                ToggleColumn::make('is_active')
                    ->label('Visible'),
            ])
            ->reorderRecordsTriggerAction(fn (Action $action): Action => $action->label('Changer l\'ordre'))
            ->recordActions([
                Action::make('viewOnSite')
                    ->label('Voir sur le site')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Category $record): string => route('catalogue.category', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Category $record): bool => $record->is_active),
                EditAction::make()
                    ->label('Renommer'),
                DeleteAction::make()
                    ->before(function (Category $record, DeleteAction $action): void {
                        if ($record->products()->exists()) {
                            Notification::make()
                                ->title('Suppression impossible')
                                ->body('Cette catégorie contient des produits : déplacez-les ou masquez la catégorie.')
                                ->danger()
                                ->send();

                            $action->cancel();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCategories::route('/'),
        ];
    }
}
