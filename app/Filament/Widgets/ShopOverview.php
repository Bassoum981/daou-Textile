<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Products\ProductResource;
use App\Support\ShopStatistics;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Chiffres clés du tableau de bord : chaque carte mène à la liste correspondante.
 */
class ShopOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|array|null $columns = ['default' => 2, 'lg' => 4];

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $statistics = app(ShopStatistics::class);
        $thisWeek = $statistics->whatsappClicks(7);
        $lastWeek = $statistics->whatsappClicks(7, offsetDays: 7);
        $unread = $statistics->unreadMessages();
        $soldOut = $statistics->soldOutProducts();

        return [
            Stat::make('Produits en ligne', $statistics->visibleProducts())
                ->icon(Heroicon::OutlinedSquares2x2)
                ->url(ProductResource::getUrl('index')),
            Stat::make('Épuisés', $soldOut)
                ->icon(Heroicon::OutlinedNoSymbol)
                ->description($soldOut > 0 ? 'À remettre en stock ou archiver' : 'Tout est disponible')
                ->url(ProductResource::getUrl('index', ['filters' => ['status' => ['value' => 'sold_out']]])),
            Stat::make('Commandes WhatsApp (7 j)', $thisWeek)
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->description(self::trend($thisWeek, $lastWeek))
                ->descriptionIcon($thisWeek >= $lastWeek ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->descriptionColor($thisWeek >= $lastWeek ? 'success' : 'gray')
                ->chart(array_values(array_slice($statistics->dailyWhatsappClicks(14), -7)))
                ->chartColor('primary'),
            Stat::make('Messages non lus', $unread)
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($unread > 0 ? 'primary' : null)
                ->description($unread > 0 ? 'Répondre aux clients' : 'Aucun message en attente')
                ->url(ContactMessageResource::getUrl('index')),
        ];
    }

    private static function trend(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? 'Nouveau cette semaine' : 'Aucun clic la semaine dernière';
        }

        $change = (int) round(($current - $previous) / $previous * 100);

        return ($change >= 0 ? '+' : '').$change.' % par rapport à la semaine dernière';
    }
}
