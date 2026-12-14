<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Catalogue fictif pour juger le rendu en local (photos unies générées avec GD).
 * Jamais appelé par DatabaseSeeder ; refuse de tourner en production.
 *
 *   php artisan db:seed --class=DemoCatalogSeeder
 */
class DemoCatalogSeeder extends Seeder
{
    /**
     * @var list<array{string, string, ?int, ProductUnit, list<string>, string, bool, bool}>
     *                                                                                       [catégorie, nom, prix, unité, couleurs, couleur hex, en avant, épuisé]
     */
    private const array PRODUCTS = [
        ['bazin-riche', 'Bazin riche Gold', 7000, ProductUnit::Meter, ['Or', 'Champagne'], '#C9A227', true, false],
        ['bazin-riche', 'Bazin riche bleu roi', 6500, ProductUnit::Meter, ['Bleu roi'], '#1F3A93', true, false],
        ['bazin-riche', 'Bazin riche bordeaux', 6500, ProductUnit::Meter, ['Bordeaux'], '#6D1A36', false, true],
        ['bazin-riche', 'Bazin getzner blanc', null, ProductUnit::Lot, ['Blanc cassé'], '#EDE8DC', true, false],
        ['tissus-coton', 'Coton imprimé wax', 3500, ProductUnit::Meter, ['Orange', 'Vert'], '#D35400', false, false],
        ['tissus-coton', 'Coton uni vert sapin', 2500, ProductUnit::Meter, ['Vert sapin'], '#1E5631', false, false],
        ['tissus-brodes', 'Brodé main fil doré', null, ProductUnit::Piece, ['Noir et or'], '#222222', true, false],
        ['tissus-brodes', 'Brodé lilas', 15000, ProductUnit::Piece, ['Lilas'], '#9B7BB8', false, false],
        ['pret-a-porter', 'Boubou bazin brodé', 25000, ProductUnit::Piece, ['Blanc', 'Bleu ciel'], '#7FB3D5', false, false],
    ];

    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoCatalogSeeder est réservé au développement.');
        }

        $this->call(CategorySeeder::class);

        foreach (self::PRODUCTS as [$categorySlug, $name, $price, $unit, $colors, $hex, $featured, $soldOut]) {
            $product = Product::create([
                'category_id' => Category::where('slug', $categorySlug)->value('id'),
                'name' => $name,
                'description' => "{$name} — tissu de démonstration. Texte à remplacer par la description du vendeur.",
                'price' => $price,
                'unit' => $unit,
                'colors' => $colors,
                'sizes' => $categorySlug === 'pret-a-porter' ? ['XL', 'XXL'] : null,
                'status' => $soldOut ? ProductStatus::SoldOut : ProductStatus::Available,
                'is_featured' => $featured,
            ]);

            $product->addMedia($this->placeholderImage($hex))
                ->usingName($name)
                ->toMediaCollection(Product::IMAGES_COLLECTION);
        }
    }

    private function placeholderImage(string $hex): string
    {
        [$red, $green, $blue] = sscanf($hex, '#%02x%02x%02x');
        $image = imagecreatetruecolor(1200, 1500);
        imagefill($image, 0, 0, imagecolorallocate($image, $red, $green, $blue));

        // Légères rayures diagonales pour évoquer une trame de tissu.
        $stripe = imagecolorallocatealpha($image, 255, 255, 255, 115);
        for ($offset = -1500; $offset < 1200; $offset += 40) {
            imageline($image, $offset, 0, $offset + 1500, 1500, $stripe);
        }

        $path = tempnam(sys_get_temp_dir(), 'demo').'.jpg';
        imagejpeg($image, $path, 85);
        imagedestroy($image);

        return $path;
    }
}
