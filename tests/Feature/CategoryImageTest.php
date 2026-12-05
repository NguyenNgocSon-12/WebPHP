<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_category_uses_the_uploaded_product_image_url(): void
    {
        Product::factory()->create(['hinh_anh' => 'storage/products/example.jpg']);
        $this->get('/')->assertOk()
            ->assertViewHas('categories', fn ($categories) => $categories[0]['image'] === url('/storage/products/example.jpg'));
    }
}
