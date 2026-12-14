<?php

namespace Tests\Feature\Site;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
    }

    public function test_product_page_shows_details_order_form_and_structured_data(): void
    {
        $product = Product::factory()->create([
            'name' => 'Bazin riche Gold',
            'price' => 7000,
            'colors' => ['Or', 'Blanc'],
            'sizes' => null,
            'description' => 'Bazin riche de haute qualité.',
        ]);

        $this->get("/produit/{$product->slug}")
            ->assertOk()
            ->assertSee('<title>Bazin riche Gold · Daou Textile</title>', false)
            ->assertSee("Réf. {$product->reference}")
            ->assertSee("7\u{202F}000 F CFA / mètre")
            ->assertSee('action="'.route('whatsapp.order', ['product' => $product]).'"', false)
            ->assertSee('<option value="Or">Or</option>', false)
            ->assertDontSee('name="size"', false)
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"priceCurrency":"XOF"', false)
            ->assertSee('"availability":"https://schema.org/InStock"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_price_on_request_product_has_no_offer_and_sold_out_asks_for_availability(): void
    {
        $product = Product::factory()->priceOnRequest()->soldOut()->create();

        $this->get("/produit/{$product->slug}")
            ->assertOk()
            ->assertSee('Prix sur demande')
            ->assertSee('Demander la disponibilité')
            ->assertDontSee('"@type":"Offer"', false)
            ->assertDontSee('product:price:amount', false);
    }

    public function test_product_page_is_shared_as_a_product(): void
    {
        $product = Product::factory()->create(['name' => 'Bazin bleu roi']);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('<meta property="og:type" content="product">', false)
            ->assertSee('<meta property="og:image:alt" content="Bazin bleu roi', false);
    }

    public function test_hidden_products_return_404(): void
    {
        $archived = Product::factory()->archived()->create();
        $inactiveCategory = Product::factory()->for(Category::factory()->inactive())->create();

        $this->get("/produit/{$archived->slug}")->assertNotFound();
        $this->get("/produit/{$inactiveCategory->slug}")->assertNotFound();
        $this->get('/produit/inconnu')->assertNotFound();
    }

    public function test_views_are_counted_once_per_session(): void
    {
        $product = Product::factory()->create();

        $this->get("/produit/{$product->slug}")->assertOk();
        $this->get("/produit/{$product->slug}")->assertOk();

        $this->assertSame(1, $product->fresh()->views_count);
    }

    public function test_related_products_show_the_same_collection_first(): void
    {
        $product = Product::factory()->create();
        $sibling = Product::factory()->for($product->category)->create(['name' => 'Bazin voisin', 'created_at' => now()->subDay()]);
        Product::factory()->create(['name' => 'Autre catégorie']);

        $this->get("/produit/{$product->slug}")
            ->assertSee('Dans la même collection')
            ->assertSeeInOrder(['Bazin voisin', 'Autre catégorie']);
    }

    public function test_related_products_fall_back_to_other_collections(): void
    {
        $product = Product::factory()->create();
        Product::factory()->create(['name' => 'Coton ailleurs']);

        $this->get("/produit/{$product->slug}")
            ->assertSee('À découvrir')
            ->assertSee('Coton ailleurs');
    }

    public function test_order_form_has_quantity_stepper_and_whatsapp_button(): void
    {
        $product = Product::factory()->create();

        $this->get("/produit/{$product->slug}")
            ->assertOk()
            ->assertSee('data-step="-1"', false)
            ->assertSee('data-step="1"', false)
            ->assertSee('name="quantity"', false)
            ->assertSee('Commander sur WhatsApp');
    }
}
