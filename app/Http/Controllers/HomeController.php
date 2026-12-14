<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\CategoryRepository;
use App\Repositories\Contracts\ProductRepository;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const int FEATURED_LIMIT = 8;

    private const int LATEST_LIMIT = 8;

    public function __invoke(ProductRepository $products, CategoryRepository $categories): View
    {
        $featured = $products->featured(self::FEATURED_LIMIT);

        return view('pages.home', [
            'categories' => $categories->activeWithProductCount(),
            'categoryCovers' => $products->categoryCovers(),
            'featured' => $featured,
            'latest' => $products->latest(self::LATEST_LIMIT)
                ->reject(fn ($product) => $featured->contains($product))
                ->values(),
        ]);
    }
}
