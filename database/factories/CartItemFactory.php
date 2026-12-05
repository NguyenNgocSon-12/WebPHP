<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartItem>
 */
class CartItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gio_hang_id' => Cart::factory(),
            'bien_the_id' => ProductVariant::factory(),
            'so_luong' => fake()->numberBetween(1, 5),
        ];
    }
}
