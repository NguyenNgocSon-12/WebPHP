<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'danh_muc_id' => Category::factory(),
            'thuong_hieu_id' => Brand::factory(),
            'ten_san_pham' => fake()->words(4, true),
            'slug' => fake()->unique()->slug(),
            'mo_ta' => fake()->sentence(),
            'hinh_anh' => fake()->slug().'.jpg',
            'trang_thai' => 'dang_ban',
        ];
    }
}
