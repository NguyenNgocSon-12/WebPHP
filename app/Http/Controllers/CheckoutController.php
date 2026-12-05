<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $cart = $this->cartFor($request);
        $cart->load(['items.variant.product']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Giỏ hàng đang trống.']);
        }

        $subtotal = $cart->items->sum(fn (CartItem $item): int => (int) $item->variant->gia * $item->so_luong);

        return view('customer.checkout.index', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $subtotal >= 1_500_000 ? 0 : 50_000,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cart = $this->cartFor($request);
        $customer = $request->user()->customer;

        $order = DB::transaction(function () use ($request, $cart, $customer): Order {
            $items = $cart->items()->with('variant.product')->lockForUpdate()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Giỏ hàng đang trống.']);
            }

            $variants = ProductVariant::query()
                ->with('product')
                ->whereKey($items->pluck('bien_the_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $subtotal = 0;

            foreach ($items as $item) {
                $variant = $variants->get($item->bien_the_id);

                if ($variant === null || $variant->product->trang_thai !== 'dang_ban' || $variant->so_luong < $item->so_luong) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm {$item->variant->product->ten_san_pham} không còn đủ số lượng.",
                    ]);
                }

                $subtotal += (int) $variant->gia * $item->so_luong;
            }

            $shipping = $subtotal >= 1_500_000 ? 0 : 50_000;
            $order = Order::query()->create([
                'khach_hang_id' => $customer->id,
                'ho_ten_nhan' => $request->string('name')->toString(),
                'so_dien_thoai_nhan' => $request->string('phone')->toString(),
                'dia_chi_nhan' => $request->string('address')->toString(),
                'tong_tien' => $subtotal + $shipping,
                'phuong_thuc_thanh_toan' => $request->string('payment')->toString(),
                'trang_thai' => 'cho_xac_nhan',
                'ghi_chu' => $request->filled('note') ? $request->string('note')->toString() : null,
            ]);

            foreach ($items as $item) {
                $variant = $variants->get($item->bien_the_id);
                $order->items()->create([
                    'bien_the_id' => $variant->id,
                    'ten_san_pham' => $variant->product->ten_san_pham,
                    'kich_thuoc' => $variant->kich_thuoc,
                    'mau_sac' => $variant->mau_sac,
                    'so_luong' => $item->so_luong,
                    'don_gia' => $variant->gia,
                ]);
                $variant->decrement('so_luong', $item->so_luong);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Đặt hàng thành công.');
    }

    private function cartFor(Request $request): Cart
    {
        $customer = $request->user()?->customer;
        abort_unless($customer instanceof Customer, 403);

        return $customer->cart()->firstOrCreate();
    }
}
