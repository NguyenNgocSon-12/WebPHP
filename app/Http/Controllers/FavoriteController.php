<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $this->customerFor($request);
        $products = $customer->favorites()
            ->with(['category', 'brand', 'variants'])
            ->where('trang_thai', 'dang_ban')
            ->latest('yeu_thich.created_at')
            ->get()
            ->map(fn (Product $product): array => $product->toStorefrontArray(true))
            ->all();

        return view('customer.account.favorites', compact('products'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->trang_thai !== 'dang_ban', 404);
        $this->customerFor($request)->favorites()->syncWithoutDetaching([$product->id]);

        return back()->with('success', 'Đã thêm vào danh sách yêu thích.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->customerFor($request)->favorites()->detach($product->id);

        return back()->with('success', 'Đã bỏ khỏi danh sách yêu thích.');
    }

    private function customerFor(Request $request): Customer
    {
        $customer = $request->user()?->customer;
        abort_unless($customer instanceof Customer, 403);

        return $customer;
    }
}
