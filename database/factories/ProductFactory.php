<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => 'Bazin '.fake()->unique()->colorName(),
            'description' => fake()->sentence(12),
            'price' => fake()->numberBetween(10, 300) * 100,
            'unit' => ProductUnit::Meter,
            'sizes' => null,
            'colors' => [fake()->safeColorName(), fake()->safeColorName()],
            'status' => ProductStatus::Available,
            'is_featured' => false,
        ];
    }

    public function priceOnRequest(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => null,
        ]);
    }

    public function soldOut(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProductStatus::SoldOut,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'archived_at' => now(),
        ]);
    }
}
