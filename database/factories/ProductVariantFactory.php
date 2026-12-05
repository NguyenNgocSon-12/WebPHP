<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'san_pham_id' => Product::factory(),
            'sku' => fake()->unique()->bothify('SKU-####-????'),
            'kich_thuoc' => fake()->randomElement(['S', 'M', 'L', '40', '41', '42']),
            'mau_sac' => fake()->safeColorName(),
            'gia' => fake()->numberBetween(100, 3500) * 1000,
            'so_luong' => fake()->numberBetween(0, 100),
        ];
    }
}
