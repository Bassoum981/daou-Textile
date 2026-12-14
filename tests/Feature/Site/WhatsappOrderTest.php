<?php

namespace Tests\Feature\Site;

use App\Enums\WhatsappClickSource;
use App\Models\Category;
use App\Models\Product;
use App\Models\WhatsappClick;
use App\Support\ShopSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
        app(ShopSettings::class)->update(['whatsapp_number' => '+22375206860']);
    }

    public function test_product_order_redirects_to_whatsapp_with_prefilled_message_and_counts_the_click(): void
    {
        $product = Product::factory()->create(['name' => 'Bazin riche Gold', 'price' => 7000]);

        $response = $this->get("/commander/{$product->slug}?source=product_card&quantity=3&color=Or");

        $location = $response->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/22375206860?text=', $location);

        $message = rawurldecode(substr($location, strpos($location, 'text=') + 5));
        $this->assertStringContainsString("Bazin riche Gold (réf. {$product->reference})", $message);
        $this->assertStringContainsString('Quantité : 3 mètres', $message);
        $this->assertStringContainsString('Couleur : Or', $message);

        $click = WhatsappClick::sole();
        $this->assertSame($product->id, $click->product_id);
        $this->assertSame(WhatsappClickSource::ProductCard, $click->source);
    }

    public function test_general_order_uses_the_floating_button_source(): void
    {
        $this->get('/commander')->assertRedirect();

        $click = WhatsappClick::sole();
        $this->assertNull($click->product_id);
        $this->assertSame(WhatsappClickSource::FloatingButton, $click->source);
    }

    public function test_falls_back_to_the_first_phone_when_no_whatsapp_number(): void
    {
        app(ShopSettings::class)->update(['whatsapp_number' => null]);

        $this->assertStringStartsWith('https://wa.me/22375090897?text=', $this->get('/commander')->headers->get('Location'));
    }

    public function test_hidden_products_cannot_be_ordered(): void
    {
        $archived = Product::factory()->archived()->create();
        $hidden = Product::factory()->for(Category::factory()->inactive())->create();

        $this->get("/commander/{$archived->slug}")->assertNotFound();
        $this->get("/commander/{$hidden->slug}")->assertNotFound();
        $this->assertSame(0, WhatsappClick::count());
    }

    public function test_invalid_parameters_are_rejected(): void
    {
        $product = Product::factory()->create();

        $this->get("/commander/{$product->slug}?source=inconnue&quantity=-2")
            ->assertSessionHasErrors(['source', 'quantity']);
        $this->assertSame(0, WhatsappClick::count());
    }

    public function test_returns_503_when_no_number_is_configured(): void
    {
        app(ShopSettings::class)->update(['whatsapp_number' => null, 'phones' => []]);

        $this->get('/commander')->assertStatus(503);
        $this->assertSame(0, WhatsappClick::count());
    }
}
