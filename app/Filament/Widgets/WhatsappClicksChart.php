<?php

namespace App\Filament\Widgets;

use App\Support\ShopStatistics;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

/**
 * Clics sur les boutons « Commander sur WhatsApp », jour par jour sur 30 jours.
 */
class WhatsappClicksChart extends ChartWidget
{
    private const int DAYS = 30;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Commandes WhatsApp';

    protected ?string $description = 'Clics sur les boutons de commande, 30 derniers jours';

    protected ?string $maxHeight = '260px';

    protected string $color = 'primary';

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $daily = app(ShopStatistics::class)->dailyWhatsappClicks(self::DAYS);

        return [
            'datasets' => [
                [
                    'label' => 'Clics WhatsApp',
                    'data' => array_values($daily),
                    'fill' => 'start',
                    'tension' => 0.35,
                    'pointRadius' => 0,
                ],
            ],
            'labels' => array_map(
                fn (string $date): string => CarbonImmutable::parse($date)->locale('fr')->isoFormat('D MMM'),
                array_keys($daily),
            ),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
                'x' => ['ticks' => ['maxTicksLimit' => 8]],
            ],
        ];
    }
}
