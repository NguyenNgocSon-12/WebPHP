<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrderStatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_order_cannot_be_cancelled_or_restore_stock(): void
    {
        $variant = ProductVariant::factory()->create(['so_luong' => 10]);
        $order = Order::factory()->create(['trang_thai' => 'hoan_thanh']);
        OrderItem::factory()->create(['don_hang_id' => $order->id, 'bien_the_id' => $variant->id, 'so_luong' => 2]);

        $this->actingAs(Account::factory()->admin()->create())->from('/admin/orders/'.$order->id)
            ->put('/admin/orders/'.$order->id, ['trang_thai' => 'da_huy'])->assertSessionHasErrors('trang_thai');

        $this->assertSame('hoan_thanh', $order->fresh()->trang_thai);
        $this->assertSame(10, $variant->fresh()->so_luong);
    }

    public static function orderTransitions(): array
    {
        return [
            ['cho_xac_nhan', 'dang_xu_ly', true], ['dang_xu_ly', 'dang_giao', true],
            ['dang_giao', 'hoan_thanh', true], ['dang_giao', 'cho_xac_nhan', false],
            ['dang_xu_ly', 'cho_xac_nhan', false], ['cho_xac_nhan', 'hoan_thanh', false],
            ['dang_giao', 'da_huy', false], ['hoan_thanh', 'dang_xu_ly', false],
            ['da_huy', 'dang_xu_ly', false],
        ];
    }

    #[DataProvider('orderTransitions')]
    public function test_order_only_moves_to_an_allowed_status(string $from, string $to, bool $allowed): void
    {
        $order = Order::factory()->create(['trang_thai' => $from]);
        $response = $this->actingAs(Account::factory()->admin()->create())->from('/admin/orders/'.$order->id)
            ->put('/admin/orders/'.$order->id, ['trang_thai' => $to]);

        if ($allowed) {
            $response->assertSessionHasNoErrors();
        } else {
            $response->assertSessionHasErrors('trang_thai');
        }
        $this->assertSame($allowed ? $to : $from, $order->fresh()->trang_thai);
    }

    public function test_cancelling_an_order_restores_stock_only_once(): void
    {
        $variant = ProductVariant::factory()->create(['so_luong' => 10]);
        $order = Order::factory()->create(['trang_thai' => 'dang_xu_ly']);
        OrderItem::factory()->create(['don_hang_id' => $order->id, 'bien_the_id' => $variant->id, 'so_luong' => 2]);
        $this->actingAs(Account::factory()->admin()->create());
        $this->put('/admin/orders/'.$order->id, ['trang_thai' => 'da_huy'])->assertSessionHasNoErrors();
        $this->put('/admin/orders/'.$order->id, ['trang_thai' => 'da_huy'])->assertSessionHasNoErrors();

        $this->assertSame('da_huy', $order->fresh()->trang_thai);
        $this->assertSame(12, $variant->fresh()->so_luong);
    }
}
