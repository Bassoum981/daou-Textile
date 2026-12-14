<?php

namespace App\Http\Controllers;

use App\Http\Requests\WhatsappRedirectRequest;
use App\Models\Product;
use App\Models\WhatsappClick;
use App\Support\WhatsappLink;
use Illuminate\Http\RedirectResponse;

/**
 * Enregistre le clic « Commander sur WhatsApp » (B06) puis redirige vers wa.me avec le message pré-rempli.
 */
class WhatsappRedirectController extends Controller
{
    public function __invoke(WhatsappRedirectRequest $request, WhatsappLink $links, ?Product $product = null): RedirectResponse
    {
        abort_if($product !== null && ! $product->isPubliclyVisible(), 404);

        $url = $product
            ? $links->forProduct(
                $product,
                $request->integer('quantity') ?: null,
                $request->string('color')->trim()->value() ?: null,
                $request->string('size')->trim()->value() ?: null,
            )
            : $links->general();

        abort_if($url === null, 503, 'Numéro WhatsApp non configuré.');

        WhatsappClick::create([
            'product_id' => $product?->id,
            'source' => $request->source(),
        ]);

        return redirect()->away($url);
    }
}
