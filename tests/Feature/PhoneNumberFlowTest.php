<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Customer;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PhoneNumberFlowTest extends TestCase
{
    use RefreshDatabase;

    public static function phoneNumbers(): array
    {
        return [
            ['0912345678', true], ['+84 912 345 678', true], ['84912345678', true],
            ['0912-345-678', true], ['012345678', false], ['01234567890', false], ['abc0912345678', false],
        ];
    }

    #[DataProvider('phoneNumbers')]
    public function test_registration_and_checkout_use_the_same_phone_rule(string $phone, bool $valid): void
    {
        $registration = $this->from('/register')->post('/register', [
            'name' => 'Khách kiểm thử', 'email' => 'phone@example.com', 'phone' => $phone,
            'password' => 'Khach@123', 'password_confirmation' => 'Khach@123', 'terms' => '1',
        ]);
        if (! $valid) {
            $registration->assertSessionHasErrors('phone');
            $customer = Customer::factory()->create();
            $this->actingAs($customer->account)->from('/checkout')
                ->post('/checkout', ['name' => 'Khách kiểm thử', 'phone' => $phone, 'address' => '123 Đường A', 'payment' => 'COD'])
                ->assertSessionHasErrors('phone');
            $this->assertDatabaseCount('don_hang', 0);

            return;
        }

        $registration->assertRedirectToRoute('login')->assertSessionHasNoErrors();
        $customer = Account::query()->where('email', 'phone@example.com')->firstOrFail()->customer;
        $this->assertSame('0912345678', $customer->so_dien_thoai);
        $this->post('/login', ['login' => $phone, 'password' => 'Khach@123'])->assertRedirectToRoute('home');
        $this->assertAuthenticatedAs($customer->account);

        $variant = ProductVariant::factory()->create(['so_luong' => 5]);
        $this->post('/cart/items', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->post('/checkout', ['name' => 'Khách kiểm thử', 'phone' => $phone, 'address' => '123 Đường A', 'payment' => 'COD'])
            ->assertSessionHasNoErrors();
        $this->assertSame('0912345678', $customer->orders()->firstOrFail()->so_dien_thoai_nhan);
    }
}
