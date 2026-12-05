<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $orders = Order::query()
            ->with('customer')
            ->withCount('items')
            ->latest()
            ->get();

        return view('admin.orders.index', ['orders' => $orders, 'statusLabels' => $this->statusLabels()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function show(Order $order): View
    {
        $order->load(['customer.account', 'items']);

        $availableStatuses = array_intersect_key(
            $this->statusLabels(),
            array_flip([$order->trang_thai, ...$order->allowedNextStatuses()]),
        );

        return view('admin.orders.show', ['order' => $order, 'statusLabels' => $availableStatuses]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order): void {
            $order = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            $newStatus = $request->validated('trang_thai');

            // Bấm lưu trạng thái hiện tại không làm thay đổi tồn kho.
            if ($newStatus === $order->trang_thai) {
                return;
            }

            if (! in_array($newStatus, $order->allowedNextStatuses(), true)) {
                throw ValidationException::withMessages([
                    'trang_thai' => 'Không thể chuyển đơn hàng sang trạng thái này.',
                ]);
            }

            if ($newStatus === 'da_huy') {
                foreach ($order->items as $item) {
                    $item->variant()->lockForUpdate()->first()?->increment('so_luong', $item->so_luong);
                }
            }

            $order->update(['trang_thai' => $newStatus]);
        });

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }

    /** @return array<string, string> */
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
}
