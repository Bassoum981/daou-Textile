<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

/**
 * Formulaire pensé pour le téléphone du vendeur : l'essentiel d'abord, le reste replié.
 */
class ProductForm
{
    public const int MAX_IMAGES = 8;

    public const int MAX_IMAGE_SIZE_KB = 10240;

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Essentiel')
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('images')
                            ->label('Photos')
                            ->helperText('La première photo sert de couverture. Glissez pour changer l\'ordre.')
                            ->collection(Product::IMAGES_COLLECTION)
                            ->disk(config('media-library.disk_name'))
                            ->visibility('public')
                            ->conversion('thumb')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->image()
                            ->acceptedFileTypes(Product::ACCEPTED_IMAGE_TYPES)
                            ->maxSize(self::MAX_IMAGE_SIZE_KB)
                            ->maxFiles(self::MAX_IMAGES)
                            ->automaticallyResizeImagesMode('contain')
                            ->automaticallyResizeImagesToWidth('2000')
                            ->automaticallyResizeImagesToHeight('2000')
                            ->panelLayout('grid')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(150),
                        Select::make('category_id')
                            ->label('Catégorie')
                            ->relationship(
                                'category',
                                'name',
                                fn (Builder $query) => $query->orderBy('position')->orderBy('name'),
                            )
                            ->native(false)
                            ->required(),
                        TextInput::make('price')
                            ->label('Prix')
                            ->helperText('Laisser vide pour afficher « Prix sur demande ».')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100_000_000)
                            ->suffix('F CFA')
                            ->inputMode('numeric'),
                        Select::make('unit')
                            ->label('Prix par')
                            ->options(ProductUnit::class)
                            ->default(ProductUnit::Meter)
                            ->native(false)
                            ->required(),
                        ToggleButtons::make('status')
                            ->label('Disponibilité')
                            ->options(ProductStatus::class)
                            ->default(ProductStatus::Available)
                            ->inline()
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Mettre en avant sur l\'accueil')
                            ->default(false),
                    ]),
                Section::make('Détails')
                    ->description('Description, couleurs, tailles, adresse web.')
                    ->collapsed()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(4)
                            ->maxLength(5000)
                            ->columnSpanFull(),
                        TagsInput::make('colors')
                            ->label('Couleurs')
                            ->placeholder('Ajouter une couleur')
                            ->nestedRecursiveRules(['string', 'max:50']),
                        TagsInput::make('sizes')
                            ->label('Tailles')
                            ->placeholder('Ajouter une taille')
                            ->suggestions(['S', 'M', 'L', 'XL', 'XXL', 'XXXL'])
                            ->nestedRecursiveRules(['string', 'max:20']),
                        TextInput::make('slug')
                            ->label('Adresse web (slug)')
                            ->helperText('Laisser vide pour la générer depuis le nom.')
                            ->alphaDash()
                            ->maxLength(180)
                            ->unique(ignoreRecord: true),
                    ]),
            ]);
    }
}
