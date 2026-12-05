<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'don_hang_id' => Order::factory(),
            'bien_the_id' => ProductVariant::factory(),
            'ten_san_pham' => fake()->words(4, true),
            'kich_thuoc' => fake()->randomElement(['', 'M', 'L', '40', '41']),
            'mau_sac' => fake()->safeColorName(),
            'so_luong' => fake()->numberBetween(1, 5),
            'don_gia' => fake()->numberBetween(100, 3500) * 1000,
        ];
    }
}
