<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Support\FounderPortrait;
use App\Support\PhoneNumber;
use App\Support\ShopSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Paramètres de la boutique (B04), en onglets : Contact (WhatsApp, coordonnées, réseaux), Livraison,
 * La Maison, Mentions légales. Chaque onglet propose un lien vers la page du site qu'il modifie.
 *
 * @property-read Schema $form
 */
class Settings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Boutique';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Infos de la boutique';

    protected static ?string $title = 'Infos de la boutique';

    protected static ?string $slug = 'parametres';

    private const int MAX_PORTRAIT_SIZE_KB = 10240;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(ShopSettings $settings): void
    {
        $values = $settings->all();

        $this->form->fill([
            ...$values,
            'phones' => $values['phones'] ?? [],
            'social_links' => $values['social_links'] ?? [],
            'delivery_zones' => $values['delivery_zones'] ?? [],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(1)
            ->components([
                Tabs::make('Rubriques')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Contact')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                self::viewOnSiteLink('contact', 'Voir la page Contact'),
                                Section::make('Commandes WhatsApp')
                                    ->schema([
                                        TextInput::make('whatsapp_number')
                                            ->label('Numéro WhatsApp de commande')
                                            ->helperText('Format international, ex. +223 75 09 08 97. Les boutons « Commander » du site ouvriront ce numéro.')
                                            ->tel()
                                            ->required()
                                            ->regex('/^\+?[\d\s.-]{8,20}$/')
                                            ->dehydrateStateUsing(fn (?string $state): ?string => PhoneNumber::normalize($state)),
                                    ]),
                                Section::make('Coordonnées')
                                    ->columns(['default' => 1, 'md' => 2])
                                    ->schema([
                                        Repeater::make('phones')
                                            ->label('Téléphones affichés')
                                            ->simple(
                                                TextInput::make('number')
                                                    ->tel()
                                                    ->required()
                                                    ->regex('/^\+?[\d\s.-]{8,20}$/'),
                                            )
                                            ->addActionLabel('Ajouter un numéro')
                                            ->maxItems(4)
                                            ->reorderable(),
                                        TextInput::make('email')
                                            ->label('E-mail qui reçoit les messages du site')
                                            ->helperText('Chaque message envoyé depuis la page Contact y est transféré.')
                                            ->email()
                                            ->maxLength(150),
                                        Textarea::make('address')
                                            ->label('Adresse')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                        Textarea::make('opening_hours')
                                            ->label('Horaires d\'ouverture')
                                            ->placeholder("Lundi – Samedi : 8 h – 19 h\nDimanche : fermé")
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                    ]),
                                Section::make('Réseaux sociaux')
                                    ->columns(['default' => 1, 'md' => 3])
                                    ->schema([
                                        TextInput::make('social_links.tiktok')
                                            ->label('TikTok')
                                            ->url()
                                            ->maxLength(255),
                                        TextInput::make('social_links.facebook')
                                            ->label('Facebook')
                                            ->url()
                                            ->maxLength(255),
                                        TextInput::make('social_links.instagram')
                                            ->label('Instagram')
                                            ->url()
                                            ->maxLength(255),
                                    ]),
                            ]),
                        Tab::make('Livraison')
                            ->icon(Heroicon::OutlinedTruck)
                            ->schema([
                                self::viewOnSiteLink('delivery', 'Voir la page Livraison'),
                                Section::make('Livraison')
                                    ->schema([
                                        Textarea::make('delivery_text')
                                            ->label('Texte d\'introduction (aussi affiché sur chaque fiche produit)')
                                            ->rows(3)
                                            ->maxLength(3000),
                                        Repeater::make('delivery_zones')
                                            ->label('Zones de livraison')
                                            ->schema([
                                                TextInput::make('zone')->label('Zone')->required()->maxLength(80),
                                                TextInput::make('delay')->label('Délai')->maxLength(80),
                                                TextInput::make('price')->label('Tarif indicatif')->maxLength(80),
                                            ])
                                            ->columns(['default' => 1, 'md' => 3])
                                            ->addActionLabel('Ajouter une zone')
                                            ->reorderable()
                                            ->maxItems(12),
                                    ]),
                            ]),
                        Tab::make('La Maison')
                            ->icon(Heroicon::OutlinedHome)
                            ->schema([
                                self::viewOnSiteLink('about', 'Voir la page La Maison'),
                                Section::make('Le promoteur et l\'histoire de la boutique')
                                    ->schema([
                                        TextInput::make('founder_name')
                                            ->label('Nom du promoteur')
                                            ->helperText('Affiché sous sa photo, sur l\'accueil et la page La Maison.')
                                            ->maxLength(100),
                                        TextInput::make('founder_title')
                                            ->label('Titre')
                                            ->placeholder('Fondateur')
                                            ->maxLength(60),
                                        FileUpload::make('founder_portrait')
                                            ->label('Portrait du promoteur')
                                            ->helperText('Photo verticale, de préférence à la lumière du jour. Sans photo, le portrait actuel reste affiché.')
                                            ->image()
                                            ->disk(FounderPortrait::DISK)
                                            ->directory(FounderPortrait::DIRECTORY)
                                            ->visibility('public')
                                            ->acceptedFileTypes(Product::ACCEPTED_IMAGE_TYPES)
                                            ->maxSize(self::MAX_PORTRAIT_SIZE_KB)
                                            ->imageEditor()
                                            // Recadrage proposé en 4:5 ; l'image est de toute façon recadrée au centre à la conversion.
                                            ->imageEditorAspectRatioOptions(['4:5']),
                                        Textarea::make('about_text')
                                            ->label('Histoire de la boutique')
                                            ->rows(8)
                                            ->maxLength(5000),
                                    ]),
                            ]),
                        Tab::make('Mentions légales')
                            ->icon(Heroicon::OutlinedScale)
                            ->schema([
                                self::viewOnSiteLink('legal', 'Voir les mentions légales'),
                                Section::make('Mentions légales')
                                    ->description('Obligatoires : qui édite le site et qui l\'héberge.')
                                    ->schema([
                                        Textarea::make('legal_publisher')
                                            ->label('Éditeur du site')
                                            ->placeholder('Nom du responsable, statut, adresse, téléphone, e-mail')
                                            ->rows(3)
                                            ->maxLength(1000),
                                        Textarea::make('legal_host')
                                            ->label('Hébergeur')
                                            ->placeholder("Nom, adresse et téléphone de l'hébergeur")
                                            ->rows(3)
                                            ->maxLength(1000),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    /**
     * Lien discret en haut d'un onglet : ouvre dans un nouvel onglet la page du site concernée.
     */
    private static function viewOnSiteLink(string $route, string $label): Actions
    {
        return Actions::make([
            Action::make('view_'.str_replace('.', '_', $route))
                ->label($label)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->link()
                ->url(route($route), shouldOpenInNewTab: true),
        ])->alignEnd();
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Enregistrer les modifications')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ])->sticky(),
                    ]),
            ]);
    }

    public function save(ShopSettings $settings, FounderPortrait $portrait): void
    {
        $previousPortrait = $settings->get('founder_portrait');
        $state = $this->form->getState();
        $newPortrait = $state['founder_portrait'] ?? null;

        if (filled($newPortrait) && $newPortrait !== $previousPortrait) {
            $portrait->process($newPortrait);
        }

        $settings->update($state);

        if ($previousPortrait !== $newPortrait) {
            $portrait->delete($previousPortrait);
        }

        Notification::make()
            ->title('Informations enregistrées')
            ->body('Elles sont déjà visibles sur le site.')
            ->success()
            ->actions([
                Action::make('viewSite')
                    ->label('Voir le site')
                    ->url(route('home'), shouldOpenInNewTab: true),
            ])
            ->send();
    }
}
