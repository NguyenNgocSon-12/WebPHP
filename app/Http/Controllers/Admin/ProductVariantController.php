<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $variants = ProductVariant::query()->with('product')->latest()->get();

        return view('admin.variants.index', compact('variants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.variants.create', ['products' => $this->products()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveProductVariantRequest $request): RedirectResponse
    {
        ProductVariant::query()->create($this->normalizedData($request));

        return redirect()->route('admin.variants.index')->with('success', 'Đã thêm biến thể.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(ProductVariant $variant): View
    {
        return view('admin.variants.edit', ['variant' => $variant, 'products' => $this->products()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveProductVariantRequest $request, ProductVariant $variant): RedirectResponse
    {
        $variant->update($this->normalizedData($request));

        return redirect()->route('admin.variants.index')->with('success', 'Đã cập nhật biến thể.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductVariant $variant): RedirectResponse
    {
        if ($variant->cartItems()->exists() || $variant->orderItems()->exists()) {
            return back()->withErrors(['delete' => 'Không thể xóa biến thể đã xuất hiện trong giỏ hàng hoặc đơn hàng.']);
        }

        $variant->delete();

        return redirect()->route('admin.variants.index')->with('success', 'Đã xóa biến thể.');
    }

    /** @return Collection<int, Product> */
    private function products(): Collection
    {
        return Product::query()->orderBy('ten_san_pham')->get();
    }

    /** @return array<string, mixed> */
    private function normalizedData(SaveProductVariantRequest $request): array
    {
        return [
            ...$request->validated(),
            'sku' => strtoupper($request->string('sku')->trim()->toString()),
            'kich_thuoc' => $request->string('kich_thuoc')->trim()->toString(),
            'mau_sac' => $request->string('mau_sac')->trim()->toString(),
        ];
    }
}
