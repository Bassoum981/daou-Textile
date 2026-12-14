<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Support\ShopSettings;
use Illuminate\View\View;

/**
 * Pages de contenu alimentées par les paramètres de la boutique (modifiables dans l'admin).
 */
class PageController extends Controller
{
    public function __construct(private readonly ShopSettings $settings) {}

    public function delivery(): View
    {
        return view('pages.delivery', [
            'zones' => array_values(array_filter(
                (array) $this->settings->get('delivery_zones', []),
                fn ($zone): bool => is_array($zone) && filled($zone['zone'] ?? null),
            )),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function videos(): View
    {
        return view('pages.videos', [
            'videos' => Video::query()
                ->active()
                ->ordered()
                ->whereHas('media', fn ($query) => $query->where('collection_name', Video::VIDEO_COLLECTION))
                ->with(['media', 'product.category'])
                ->get(),
        ]);
    }

    public function legal(): View
    {
        return view('pages.legal');
    }
}
