<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $statusLabels = $this->statusLabels();

        $orders = $customer->orders()
            ->withCount('items')
            ->latest()
            ->get()
            ->map(fn (Order $order): array => [
                'id' => $order->id,
                'code' => 'MV'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                'date' => $order->created_at->format('d/m/Y'),
                'total' => (int) $order->tong_tien,
                'status' => $statusLabels[$order->trang_thai],
                'items' => $order->items_count,
            ])
            ->all();

        return view('customer.account.orders', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);
        $order->load(['items.variant.product']);

        $statusLabel = $this->statusLabels()[$order->trang_thai];

        return view('customer.account.order-show', compact('order', 'statusLabel'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($request, $order);

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->trang_thai !== 'cho_xac_nhan') {
                abort(422, 'Chỉ có thể hủy đơn đang chờ xác nhận.');
            }

            foreach ($lockedOrder->items as $item) {
                $item->variant()->lockForUpdate()->first()?->increment('so_luong', $item->so_luong);
            }

            $lockedOrder->update(['trang_thai' => 'da_huy']);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Đã hủy đơn hàng và hoàn lại tồn kho.');
    }

    private function statusLabels(): array
    {
        return [
            'cho_xac_nhan' => 'Chờ xác nhận',
            'dang_xu_ly' => 'Đang xử lý',
            'dang_giao' => 'Đang giao',
            'hoan_thanh' => 'Hoàn thành',
            'da_huy' => 'Đã hủy',
        ];
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($order->khach_hang_id === $request->user()?->customer?->id, 404);
    }
}
