<?php

namespace App\Support;

use App\Models\Product;

/**
 * Construit les liens https://wa.me avec message pré-rempli (F04).
 */
class WhatsappLink
{
    public function __construct(private readonly ShopSettings $settings) {}

    /**
     * Numéro de commande : le numéro WhatsApp des paramètres, à défaut le premier téléphone affiché.
     */
    public function number(): ?string
    {
        $phones = (array) $this->settings->get('phones', []);

        return PhoneNumber::forWhatsapp($this->settings->get('whatsapp_number') ?: ($phones[0] ?? null));
    }

    public function forProduct(Product $product, ?int $quantity = null, ?string $color = null, ?string $size = null): ?string
    {
        $lines = [
            'Bonjour Daou Textile, je souhaite commander :',
            "• {$product->name} (réf. {$product->reference})",
            '• Prix affiché : '.$product->formattedPrice(),
        ];

        if ($quantity !== null) {
            $lines[] = "• Quantité : {$quantity} ".$product->unit->perUnitLabel().($quantity > 1 ? 's' : '');
        }

        if (filled($color)) {
            $lines[] = "• Couleur : {$color}";
        }

        if (filled($size)) {
            $lines[] = "• Taille : {$size}";
        }

        if (app('router')->has('products.show')) {
            $lines[] = route('products.show', $product->slug);
        }

        return $this->build(implode("\n", $lines));
    }

    public function general(): ?string
    {
        return $this->build('Bonjour Daou Textile, je souhaite avoir des informations sur vos tissus.');
    }

    private function build(string $message): ?string
    {
        $number = $this->number();

        if ($number === null) {
            return null;
        }

        return "https://wa.me/{$number}?text=".rawurlencode($message);
    }
}
