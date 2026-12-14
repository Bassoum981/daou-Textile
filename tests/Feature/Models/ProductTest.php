<?php

namespace Tests\Feature\Models;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_reference_is_generated_from_id_on_creation(): void
    {
        $product = Product::factory()->create();

        $this->assertSame('DT-'.str_pad((string) $product->id, 4, '0', STR_PAD_LEFT), $product->reference);
        $this->assertSame($product->reference, $product->fresh()->reference);
    }

    public function test_slug_is_generated_and_kept_unique(): void
    {
        $first = Product::factory()->create(['name' => 'Bazin riche Gold']);
        $second = Product::factory()->create(['name' => 'Bazin riche Gold']);

        $this->assertSame('bazin-riche-gold', $first->slug);
        $this->assertSame('bazin-riche-gold-2', $second->slug);
    }

    public function test_slug_is_not_changed_when_product_is_renamed(): void
    {
        $product = Product::factory()->create(['name' => 'Bazin riche Gold']);

        $product->update(['name' => 'Bazin riche Gold 2026']);

        $this->assertSame('bazin-riche-gold', $product->fresh()->slug);
    }

    public function test_null_price_means_price_on_request(): void
    {
        $this->assertTrue(Product::factory()->priceOnRequest()->create()->isPriceOnRequest());
        $this->assertFalse(Product::factory()->create(['price' => 7000])->isPriceOnRequest());
    }

    public function test_defaults_and_casts(): void
    {
        $product = Product::factory()->create(['colors' => ['Or', 'Blanc'], 'sizes' => ['XL', 'XXL']]);
        $product->refresh();

        $this->assertSame(ProductUnit::Meter, $product->unit);
        $this->assertSame(ProductStatus::Available, $product->status);
        $this->assertSame(['Or', 'Blanc'], $product->colors);
        $this->assertSame(['XL', 'XXL'], $product->sizes);
        $this->assertSame(0, $product->views_count);
        $this->assertTrue($product->isAvailable());
    }

    public function test_visible_scope_excludes_archived_products_and_inactive_categories(): void
    {
        $visible = Product::factory()->create();
        Product::factory()->archived()->create();
        Product::factory()->for(Category::factory()->inactive())->create();

        $this->assertSame([$visible->id], Product::visible()->pluck('id')->all());
    }

    public function test_featured_and_available_scopes(): void
    {
        $featured = Product::factory()->featured()->create();
        $soldOut = Product::factory()->soldOut()->create();

        $this->assertSame([$featured->id], Product::featured()->pluck('id')->all());
        $this->assertNotContains($soldOut->id, Product::available()->pluck('id')->all());
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();

        $this->expectException(QueryException::class);

        $product->category->delete();
    }

    public function test_images_collection_only_accepts_jpeg_png_and_webp(): void
    {
        $collection = (new Product)->getMediaCollection(Product::IMAGES_COLLECTION);

        $this->assertNotNull($collection);
        $this->assertSame(['image/jpeg', 'image/png', 'image/webp'], $collection->acceptsMimeTypes);
    }
}
