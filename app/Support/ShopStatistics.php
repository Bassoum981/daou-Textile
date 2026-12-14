<?php

namespace App\Support;

use App\Enums\ProductStatus;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\WhatsappClick;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

/**
 * Statistiques simples du tableau de bord (B06) : produits, clics WhatsApp, messages.
 */
class ShopStatistics
{
    public function visibleProducts(): int
    {
        return Product::query()->visible()->count();
    }

    public function soldOutProducts(): int
    {
        return Product::query()->visible()->where('status', ProductStatus::SoldOut)->count();
    }

    public function unreadMessages(): int
    {
        return ContactMessage::query()->unread()->count();
    }

    /**
     * Clics WhatsApp sur les $days derniers jours (aujourd'hui compris), décalés de $offsetDays.
     */
    public function whatsappClicks(int $days, int $offsetDays = 0): int
    {
        $end = CarbonImmutable::today()->subDays($offsetDays)->endOfDay();

        return WhatsappClick::query()
            ->whereBetween('created_at', [$end->subDays($days - 1)->startOfDay(), $end])
            ->count();
    }

    /**
     * Clics par jour, du plus ancien au plus récent ; les jours sans clic valent 0.
     * Regroupement en PHP : quelques centaines de lignes au plus, et indépendant du moteur SQL.
     *
     * @return array<string, int> date (Y-m-d) => nombre de clics
     */
    public function dailyWhatsappClicks(int $days): array
    {
        $start = CarbonImmutable::today()->subDays($days - 1);

        $counts = WhatsappClick::query()
            ->where('created_at', '>=', $start)
            ->pluck('created_at')
            ->countBy(fn ($createdAt): string => $createdAt->format('Y-m-d'));

        $daily = [];

        for ($offset = 0; $offset < $days; $offset++) {
            $date = $start->addDays($offset)->format('Y-m-d');
            $daily[$date] = (int) $counts->get($date, 0);
        }

        return $daily;
    }

    /**
     * @return Builder<Product>
     */
    public function mostViewedQuery(): Builder
    {
        return Product::query()
            ->with(['category', 'media'])
            ->where('views_count', '>', 0)
            ->orderByDesc('views_count');
    }

    /**
     * Produits les plus commandés : clics WhatsApp sur les $days derniers jours.
     *
     * @return Builder<Product>
     */
    public function mostOrderedQuery(int $days): Builder
    {
        $recent = fn (Builder $query) => $query->where('created_at', '>=', CarbonImmutable::today()->subDays($days - 1));

        return Product::query()
            ->with(['category', 'media'])
            ->whereHas('whatsappClicks', $recent)
            ->withCount(['whatsappClicks as recent_clicks_count' => $recent])
            ->orderByDesc('recent_clicks_count');
    }
}
