<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Customer;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_locked_account_is_logged_out_on_its_next_request(): void
    {
        $admin = Account::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $admin->update(['trang_thai' => 'khoa']);

        $this->get('/admin')->assertRedirectToRoute('login')->assertSessionHasErrors('login');
        $this->assertGuest();
        $this->get('/')->assertOk();
    }

    public function test_locked_customer_cannot_modify_the_cart(): void
    {
        $customer = Customer::factory()->create();
        $account = $customer->account;
        $this->actingAs($account);
        $account->update(['trang_thai' => 'khoa']);
        $variant = ProductVariant::factory()->create(['so_luong' => 5]);
        $this->post('/cart/items', ['variant_id' => $variant->id, 'quantity' => 1])->assertRedirectToRoute('login');
        $this->assertGuest();
        $this->assertDatabaseCount('chi_tiet_gio_hang', 0);
    }
}
