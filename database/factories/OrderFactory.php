<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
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
            'ho_ten_nhan' => fake()->name(),
            'so_dien_thoai_nhan' => fake()->numerify('09########'),
            'dia_chi_nhan' => fake()->address(),
            'tong_tien' => fake()->numberBetween(100, 5000) * 1000,
            'phuong_thuc_thanh_toan' => fake()->randomElement(['COD', 'chuyen_khoan']),
            'trang_thai' => 'cho_xac_nhan',
            'ghi_chu' => null,
        ];
    }
}
