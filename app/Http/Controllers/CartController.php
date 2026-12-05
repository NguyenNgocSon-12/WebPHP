<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->cartFor($request);
        $cart->load(['items.variant.product']);
        $subtotal = $cart->items->sum(fn (CartItem $item): int => (int) $item->variant->gia * $item->so_luong);

        return view('customer.cart.index', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $subtotal >= 1_500_000 || $subtotal === 0 ? 0 : 50_000,
        ]);
    }

    public function store(AddCartItemRequest $request): RedirectResponse
    {
        $cart = $this->cartFor($request);
        $variant = ProductVariant::query()->with('product')->findOrFail($request->integer('variant_id'));

        if ($variant->product->trang_thai !== 'dang_ban' || $variant->so_luong < 1) {
            return back()->withErrors(['variant_id' => 'Phiên bản này hiện đã hết hàng.']);
        }

        $item = $cart->items()->firstOrNew(['bien_the_id' => $variant->id]);
        $newQuantity = ($item->exists ? $item->so_luong : 0) + $request->integer('quantity');

        if ($newQuantity > 99) {
            return back()->withErrors([
                'quantity' => 'Mỗi sản phẩm trong giỏ hàng chỉ được có tối đa 99 chiếc.',
            ])->withInput();
        }

        if ($newQuantity > $variant->so_luong) {
            return back()->withErrors(['quantity' => "Chỉ còn {$variant->so_luong} sản phẩm trong kho."]);
        }

        $item->so_luong = $newQuantity;
        $item->save();

        return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeItem($request, $cartItem);
        $cartItem->load('variant');
        $quantity = $request->integer('quantity');

        if ($quantity > $cartItem->variant->so_luong) {
            return back()->withErrors([
                'quantity' => "Chỉ còn {$cartItem->variant->so_luong} sản phẩm trong kho.",
            ], 'cartItem'.$cartItem->id)->withInput();
        }

        $cartItem->update(['so_luong' => $quantity]);

        return back()->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeItem($request, $cartItem);
        $cartItem->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    private function cartFor(Request $request): Cart
    {
        $customer = $request->user()?->customer;
        abort_unless($customer instanceof Customer, 403);

        return $customer->cart()->firstOrCreate();
    }

    private function authorizeItem(Request $request, CartItem $cartItem): void
    {
        abort_unless($cartItem->cart()->where('khach_hang_id', $request->user()?->customer?->id)->exists(), 404);
    }
}
