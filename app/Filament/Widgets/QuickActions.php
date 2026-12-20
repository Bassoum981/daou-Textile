<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\Help;
use App\Filament\Pages\Settings;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Products\ProductResource;
use App\Support\ShopStatistics;
use Filament\Widgets\Widget;

/**
 * Accueil du back-office : grandes tuiles tactiles pour les gestes du quotidien.
 */
class QuickActions extends Widget
{
    protected static ?int $sort = 0;

    /** Affichées immédiatement, sans chargement différé : c'est le point d'entrée du vendeur. */
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.quick-actions';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $unread = app(ShopStatistics::class)->unreadMessages();

        return [
            'tiles' => [
                [
                    'label' => 'Ajouter un produit',
                    'hint' => 'Photos, nom et prix',
                    'icon' => 'heroicon-o-plus-circle',
                    'url' => ProductResource::getUrl('create'),
                    'primary' => true,
                ],
                [
                    'label' => 'Mes produits',
                    'hint' => 'Changer un prix, marquer épuisé',
                    'icon' => 'heroicon-o-shopping-bag',
                    'url' => ProductResource::getUrl('index'),
                ],
                [
                    'label' => 'Messages',
                    'hint' => $unread > 0 ? trans_choice(':count nouveau message|:count nouveaux messages', $unread) : 'Aucun nouveau message',
                    'icon' => 'heroicon-o-inbox-arrow-down',
                    'url' => ContactMessageResource::getUrl('index'),
                    'badge' => $unread > 0 ? $unread : null,
                ],
                [
                    'label' => 'Infos de la boutique',
                    'hint' => 'Téléphones, horaires, livraison',
                    'icon' => 'heroicon-o-building-storefront',
                    'url' => Settings::getUrl(),
                ],
                [
                    'label' => 'Voir le site',
                    'hint' => 'Comme le voient vos clients',
                    'icon' => 'heroicon-o-arrow-top-right-on-square',
                    'url' => route('home'),
                    'external' => true,
                ],
                [
                    'label' => 'Aide',
                    'hint' => 'Comment faire, pas à pas',
                    'icon' => 'heroicon-o-question-mark-circle',
                    'url' => Help::getUrl(),
                ],
            ],
        ];
    }
}
