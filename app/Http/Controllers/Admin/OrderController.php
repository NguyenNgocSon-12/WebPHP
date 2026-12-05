<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB; 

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

        return view('admin.orders.show', ['order' => $order, 'statusLabels' => $this->statusLabels()]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
{
    DB::transaction(function () use ($request, $order): void {
        $order = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
        $new = $request->validated('trang_thai');

        abort_if($order->trang_thai === 'da_huy', 422, 'Đơn đã hủy, không thể đổi trạng thái.');

        if ($new === 'da_huy') {
            foreach ($order->items as $item) {
                $item->variant()->lockForUpdate()->first()?->increment('so_luong', $item->so_luong);
            }
        }

        $order->update(['trang_thai' => $new]);
    });

    return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }
    /**
     * Remove the specified resource from storage.
     */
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
