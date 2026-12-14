<?php

namespace Database\Factories;

use App\Enums\WhatsappClickSource;
use App\Models\Product;
use App\Models\WhatsappClick;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WhatsappClick>
 */
class WhatsappClickFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'source' => WhatsappClickSource::ProductPage,
        ];
    }
}
