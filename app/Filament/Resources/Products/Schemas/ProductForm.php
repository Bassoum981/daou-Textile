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
 * Formulaire pensé pour le téléphone du vendeur : l'essentiel d'abord, le reste replié,
 * en mots simples avec un exemple sous chaque champ. L'adresse web (slug) est générée depuis le nom.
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
                Section::make('Le produit')
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('images')
                            ->label('Photos')
                            ->helperText('Ajoutez 2 à 8 photos prises à la lumière du jour. La première est la photo principale ; maintenez une photo et faites-la glisser pour changer l\'ordre.')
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
                            ->label('Nom du produit')
                            ->placeholder('Ex. Bazin riche Gold bleu nuit')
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
                            ->placeholder('Ex. 7000')
                            ->helperText('En francs CFA, chiffres seulement. Laissez vide pour afficher « Prix sur demande ».')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100_000_000)
                            ->suffix('F CFA')
                            ->inputMode('numeric'),
                        Select::make('unit')
                            ->label('Ce prix est pour')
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
                            ->label('Afficher sur la page d\'accueil')
                            ->helperText('Pour vos plus beaux tissus : ils apparaissent dans la vitrine de l\'accueil.')
                            ->default(false),
                    ]),
                Section::make('Plus de détails (facultatif)')
                    ->description('Touchez ici pour ajouter une description, les couleurs et les tailles.')
                    ->collapsed()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('Ex. Bazin riche de qualité supérieure, très brillant, vendu par 3 mètres.')
                            ->rows(4)
                            ->maxLength(5000)
                            ->columnSpanFull(),
                        TagsInput::make('colors')
                            ->label('Couleurs')
                            ->placeholder('Tapez une couleur puis « Entrée »')
                            ->helperText('Ex. bleu nuit, or, blanc. Une couleur à la fois, validée avec la touche Entrée (↵).')
                            ->nestedRecursiveRules(['string', 'max:50']),
                        TagsInput::make('sizes')
                            ->label('Tailles')
                            ->placeholder('Tapez une taille puis « Entrée »')
                            ->helperText('Pour le prêt-à-porter seulement. Touchez une suggestion ou tapez la taille.')
                            ->suggestions(['S', 'M', 'L', 'XL', 'XXL', 'XXXL'])
                            ->nestedRecursiveRules(['string', 'max:20']),
                    ]),
            ]);
    }
}
