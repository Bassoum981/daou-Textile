<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const int RELATED_LIMIT = 4;

    private const string VIEWED_SESSION_KEY = 'viewed_products';

    public function __construct(private readonly ProductRepository $products) {}

    public function show(Request $request, string $slug): View
    {
        $product = $this->products->findVisibleBySlug($slug);

        abort_if($product === null, 404);

        $this->recordViewOncePerSession($request, $product);

        return view('pages.product', [
            'product' => $product,
            'related' => $this->products->related($product, self::RELATED_LIMIT),
        ]);
    }

    /**
     * Une vue par produit et par session (B06 : produits les plus vus), pour ne pas compter les rechargements.
     */
    private function recordViewOncePerSession(Request $request, Product $product): void
    {
        /** @var list<int> $viewed */
        $viewed = $request->session()->get(self::VIEWED_SESSION_KEY, []);

        if (in_array($product->id, $viewed, true)) {
            return;
        }

        $this->products->recordView($product);
        $request->session()->put(self::VIEWED_SESSION_KEY, array_slice([...$viewed, $product->id], -200));
    }
}
