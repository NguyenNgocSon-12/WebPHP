<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tai_khoan_id' => Account::factory(),
            'ho_ten' => fake()->name(),
            'so_dien_thoai' => fake()->numerify('09########'),
        ];
    }
}
