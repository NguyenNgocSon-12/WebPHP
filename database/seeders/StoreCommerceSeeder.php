<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class StoreCommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = collect([
            'an.nguyen@gmail.com',
            'binh.tran@gmail.com',
            'chi.le@gmail.com',
        ])->mapWithKeys(fn (string $email): array => [$email => $this->customerByEmail($email)]);

        $carts = $customers->map(fn (Customer $customer): Cart => Cart::query()->create([
            'khach_hang_id' => $customer->id,
        ]));

        $this->addCartItem($carts['an.nguyen@gmail.com'], 'NIKE-AZ-40-DEN', 1);
        $this->addCartItem($carts['an.nguyen@gmail.com'], 'NIKE-DF-M-DEN', 2);
        $this->addCartItem($carts['binh.tran@gmail.com'], 'YNX-AX88-DEN', 1);

        foreach ($this->orders() as $orderData) {
            $order = Order::query()->create([
                'khach_hang_id' => $customers[$orderData['email']]->id,
                'ho_ten_nhan' => $orderData['recipient'],
                'so_dien_thoai_nhan' => $orderData['phone'],
                'dia_chi_nhan' => $orderData['address'],
                'tong_tien' => $orderData['total'],
                'phuong_thuc_thanh_toan' => $orderData['payment'],
                'trang_thai' => $orderData['status'],
                'ghi_chu' => $orderData['note'],
            ]);

            foreach ($orderData['items'] as $itemData) {
                $variant = ProductVariant::query()->with('product')->where('sku', $itemData['sku'])->firstOrFail();

                $order->items()->create([
                    'bien_the_id' => $variant->id,
                    'ten_san_pham' => $variant->product->ten_san_pham,
                    'kich_thuoc' => $variant->kich_thuoc,
                    'mau_sac' => $variant->mau_sac,
                    'so_luong' => $itemData['quantity'],
                    'don_gia' => $itemData['price'],
                ]);
            }
        }
    }

    private function customerByEmail(string $email): Customer
    {
        return Account::query()->where('email', $email)->firstOrFail()->customer()->firstOrFail();
    }

    private function addCartItem(Cart $cart, string $sku, int $quantity): void
    {
        $variant = ProductVariant::query()->where('sku', $sku)->firstOrFail();

        $cart->items()->create([
            'bien_the_id' => $variant->id,
            'so_luong' => $quantity,
        ]);
    }

    /**
     * @return array<int, array{
     *     email: string,
     *     recipient: string,
     *     phone: string,
     *     address: string,
     *     total: int,
     *     payment: string,
     *     status: string,
     *     note: ?string,
     *     items: array<int, array{sku: string, quantity: int, price: int}>
     * }>
     */
    private function orders(): array
    {
        return [
            [
                'email' => 'an.nguyen@gmail.com', 'recipient' => 'Nguyễn Văn An', 'phone' => '0912345678',
                'address' => '12 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh', 'total' => 2090000,
                'payment' => 'COD', 'status' => 'hoan_thanh', 'note' => null,
                'items' => [
                    ['sku' => 'NIKE-AZ-41-DEN', 'quantity' => 1, 'price' => 1850000],
                    ['sku' => 'NIKE-TAT-M', 'quantity' => 2, 'price' => 120000],
                ],
            ],
            [
                'email' => 'binh.tran@gmail.com', 'recipient' => 'Trần Thị Bình', 'phone' => '0923456789',
                'address' => '45 Lê Lợi, Quận 3, TP. Hồ Chí Minh', 'total' => 3850000,
                'payment' => 'chuyen_khoan', 'status' => 'dang_giao', 'note' => 'Giao giờ hành chính',
                'items' => [
                    ['sku' => 'YNX-AX88-DEN', 'quantity' => 1, 'price' => 3200000],
                    ['sku' => 'ADI-BONG-S5', 'quantity' => 1, 'price' => 650000],
                ],
            ],
            [
                'email' => 'an.nguyen@gmail.com', 'recipient' => 'Nguyễn Văn An', 'phone' => '0912345678',
                'address' => '12 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh', 'total' => 1010000,
                'payment' => 'COD', 'status' => 'cho_xac_nhan', 'note' => null,
                'items' => [
                    ['sku' => 'ADI-TIRO-M-DEN', 'quantity' => 2, 'price' => 380000],
                    ['sku' => 'ADI-MU-DEN', 'quantity' => 1, 'price' => 250000],
                ],
            ],
            [
                'email' => 'chi.le@gmail.com', 'recipient' => 'Lê Hoàng Chi', 'phone' => '0934567890',
                'address' => '88 Trần Hưng Đạo, Quận 5, TP. Hồ Chí Minh', 'total' => 280000,
                'payment' => 'COD', 'status' => 'da_huy', 'note' => 'Khách đổi ý, không mua',
                'items' => [['sku' => 'LN-YOGA-TIM', 'quantity' => 1, 'price' => 280000]],
            ],
            [
                'email' => 'chi.le@gmail.com', 'recipient' => 'Lê Hoàng Chi', 'phone' => '0934567890',
                'address' => '88 Trần Hưng Đạo, Quận 5, TP. Hồ Chí Minh', 'total' => 2500000,
                'payment' => 'COD', 'status' => 'dang_xu_ly', 'note' => null,
                'items' => [
                    ['sku' => 'ADI-PRE-40-XANH', 'quantity' => 1, 'price' => 2200000],
                    ['sku' => 'LN-TA-3KG', 'quantity' => 2, 'price' => 150000],
                ],
            ],
        ];
    }
}
