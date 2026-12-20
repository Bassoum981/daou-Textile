<?php

namespace App\Filament\Resources\Videos;

use App\Filament\Resources\Videos\Pages\ManageVideos;
use App\Models\Product;
use App\Models\Video;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Vidéos de la page publique « Vidéos » : téléversées par le vendeur, lues sans le son sur le site.
 */
class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'vidéo';

    protected static ?string $pluralModelLabel = 'vidéos';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                SpatieMediaLibraryFileUpload::make('video')
                    ->label('Vidéo')
                    ->helperText('MP4, 40 Mo maximum. Idéal : 15 à 30 secondes, format vertical, 720p.')
                    ->collection(Video::VIDEO_COLLECTION)
                    ->disk(config('media-library.disk_name'))
                    ->visibility('public')
                    ->acceptedFileTypes(Video::ACCEPTED_VIDEO_TYPES)
                    ->maxSize(Video::MAX_VIDEO_SIZE_KB)
                    ->required(),
                TextInput::make('title')
                    ->label('Titre')
                    ->placeholder('Bazin riche bleu nuit')
                    ->required()
                    ->maxLength(120),
                Select::make('product_id')
                    ->label('Produit présenté (facultatif)')
                    ->helperText('Ajoute un lien « Voir ce tissu » sous la vidéo.')
                    ->relationship('product', 'name', fn (Builder $query) => $query->whereNull('archived_at')->orderBy('name'))
                    ->getOptionLabelFromRecordUsing(fn (Product $record): string => "{$record->name} ({$record->reference})")
                    ->searchable()
                    ->preload()
                    ->native(false),
                SpatieMediaLibraryFileUpload::make('poster')
                    ->label('Image d\'aperçu (facultatif)')
                    ->helperText('Affichée avant le démarrage de la vidéo. Sans image, la première image de la vidéo est utilisée.')
                    ->collection(Video::POSTER_COLLECTION)
                    ->disk(config('media-library.disk_name'))
                    ->visibility('public')
                    ->image()
                    ->acceptedFileTypes(Product::ACCEPTED_IMAGE_TYPES)
                    ->maxSize(8 * 1024),
                Toggle::make('is_active')
                    ->label('Visible sur le site')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                SpatieMediaLibraryImageColumn::make('poster')
                    ->label('')
                    ->collection(Video::POSTER_COLLECTION)
                    ->conversion('poster')
                    ->imageHeight(64),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                TextColumn::make('product.name')
                    ->label('Produit')
                    ->placeholder('—'),
                ToggleColumn::make('is_active')
                    ->label('Visible'),
            ])
            ->reorderRecordsTriggerAction(fn (Action $action): Action => $action->label('Changer l\'ordre'))
            ->emptyStateHeading('Aucune vidéo pour le moment')
            ->emptyStateDescription('Ajoutez une courte vidéo verticale (15 à 30 secondes) de vos tissus.')
            ->recordActions([
                EditAction::make()
                    ->label('Modifier'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVideos::route('/'),
        ];
    }
}
