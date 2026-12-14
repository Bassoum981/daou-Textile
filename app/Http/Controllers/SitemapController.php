<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Repositories\Contracts\CategoryRepository;
use App\Support\CatalogCache;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    /**
     * @var list<string>
     */
    private const array STATIC_ROUTES = ['home', 'catalogue.index', 'videos', 'delivery', 'about', 'contact', 'legal'];

    /**
     * Pages dont le contenu change avec le catalogue (lastmod = dernière mise à jour d'un produit visible).
     *
     * @var list<string>
     */
    private const array CATALOGUE_ROUTES = ['home', 'catalogue.index'];

    public function __invoke(CategoryRepository $categories, CatalogCache $cache): Response
    {
        $xml = $cache->remember('sitemap', function () use ($categories): string {
            $catalogueUpdatedAt = Product::query()->visible()->max('updated_at');
            $catalogueLastmod = $catalogueUpdatedAt ? Carbon::parse($catalogueUpdatedAt)->toAtomString() : null;

            $urls = collect(self::STATIC_ROUTES)
                ->map(fn (string $route): array => [
                    'loc' => route($route),
                    'lastmod' => in_array($route, self::CATALOGUE_ROUTES, true) ? $catalogueLastmod : null,
                ]);

            foreach ($categories->activeWithProductCount() as $category) {
                $urls->push(['loc' => route('catalogue.category', $category->slug), 'lastmod' => $catalogueLastmod]);
            }

            Product::query()->visible()->select(['slug', 'updated_at'])->orderBy('id')
                ->each(fn (Product $product) => $urls->push([
                    'loc' => route('products.show', $product->slug),
                    'lastmod' => $product->updated_at?->toAtomString(),
                ]));

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
