<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartQuantityLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_cart_additions_cannot_exceed_99(): void
    {
        $customer = Customer::factory()->create();
        $variant = ProductVariant::factory()->create(['so_luong' => 300]);
        $this->actingAs($customer->account);
        $this->post('/cart/items', ['variant_id' => $variant->id, 'quantity' => 99])->assertSessionHasNoErrors();
        $this->from('/products/'.$variant->product->slug)
            ->post('/cart/items', ['variant_id' => $variant->id, 'quantity' => 1])->assertSessionHasErrors('quantity');

        $this->assertSame(99, $customer->cart->items()->first()->so_luong);
    }
}
