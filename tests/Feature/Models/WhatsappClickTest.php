<?php

namespace Tests\Feature\Models;

use App\Enums\WhatsappClickSource;
use App\Models\Product;
use App\Models\WhatsappClick;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappClickTest extends TestCase
{
    use RefreshDatabase;

    public function test_click_without_product_is_allowed_for_the_floating_button(): void
    {
        $click = WhatsappClick::create(['source' => WhatsappClickSource::FloatingButton]);

        $this->assertNull($click->product_id);
        $this->assertNotNull($click->fresh()->created_at);
    }

    public function test_clicks_are_kept_when_the_product_is_deleted(): void
    {
        $click = WhatsappClick::factory()->create();

        $click->product->delete();

        $this->assertNull($click->fresh()->product_id);
    }

    public function test_product_counts_its_clicks(): void
    {
        $product = Product::factory()->create();
        WhatsappClick::factory()->count(3)->for($product)->create();

        $this->assertSame(3, $product->whatsappClicks()->count());
    }
}
