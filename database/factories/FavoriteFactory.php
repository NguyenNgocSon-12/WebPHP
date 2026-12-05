<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Favorite>
 */
class FavoriteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'khach_hang_id' => Customer::factory(),
            'san_pham_id' => Product::factory(),
        ];
    }
}
