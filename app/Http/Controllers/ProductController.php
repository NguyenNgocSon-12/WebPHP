<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductFilterRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(ProductFilterRequest $request): View
    {
        $categories = array_values(array_filter((array) $request->input('categories', $request->filled('category') ? [$request->string('category')->toString()] : [])));
        $brands = array_values(array_filter((array) $request->input('brands', [])));
        $query = Product::query()
            ->with(['category', 'brand', 'variants'])
            ->where('trang_thai', 'dang_ban')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim()->toString().'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('ten_san_pham', 'like', $term)
                        ->orWhereHas('category', fn ($query) => $query->where('ten_danh_muc', 'like', $term))
                        ->orWhereHas('brand', fn ($query) => $query->where('ten_thuong_hieu', 'like', $term));
                });
            })
            ->when($categories !== [], fn ($query) => $query->whereHas('category', fn ($query) => $query->whereIn('ten_danh_muc', $categories)))
            ->when($brands !== [], fn ($query) => $query->whereHas('brand', fn ($query) => $query->whereIn('ten_thuong_hieu', $brands)))
            ->when($request->filled('max_price'), fn ($query) => $query->whereHas('variants', fn ($query) => $query->where('gia', '<=', $request->integer('max_price'))))
            ->withMin('variants', 'gia');

        match ($request->input('sort')) {
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'price-asc' => $query->orderBy('variants_min_gia'),
            'price-desc' => $query->orderByDesc('variants_min_gia'),
            default => $query->orderBy('id'),
        };

        $favoriteIds = $request->user()?->customer?->favorites()->pluck('san_pham.id')->all() ?? [];
        $products = $query->paginate(12)->withQueryString();
        $products->through(fn (Product $product): array => $product->toStorefrontArray(in_array($product->id, $favoriteIds, true)));

        return view('customer.products.index', [
            'catalogTitle' => match (true) {
                $request->input('q') === 'chạy bộ' => 'Chạy bộ',
                count($categories) === 1 => $categories[0],
                $request->input('sort') === 'newest' => 'Hàng mới',
                default => 'Tất cả sản phẩm',
            },
            'products' => $products,
            'categoryOptions' => Category::query()->orderBy('id')->pluck('ten_danh_muc')->all(),
            'brandOptions' => Brand::query()->orderBy('id')->pluck('ten_thuong_hieu')->all(),
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        abort_if($product->trang_thai !== 'dang_ban', 404);

        $product->load(['category', 'brand', 'variants']);
        $favoriteIds = $request->user()?->customer?->favorites()->pluck('san_pham.id')->all() ?? [];
        $relatedProducts = Product::query()
            ->with(['category', 'brand', 'variants'])
            ->where('trang_thai', 'dang_ban')
            ->where('danh_muc_id', $product->danh_muc_id)
            ->whereKeyNot($product->id)
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (Product $relatedProduct): array => $relatedProduct->toStorefrontArray(in_array($relatedProduct->id, $favoriteIds, true)))
            ->all();

        return view('customer.products.show', [
            'product' => $product->toStorefrontArray(in_array($product->id, $favoriteIds, true)),
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
