<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $favoriteIds = $request->user()?->customer?->favorites()->pluck('san_pham.id')->all() ?? [];
        $featuredProducts = Product::query()
            ->with(['category', 'brand', 'variants'])
            ->where('trang_thai', 'dang_ban')
            ->orderBy('id')
            ->limit(4)
            ->get()
            ->map(fn (Product $product): array => $product->toStorefrontArray(in_array($product->id, $favoriteIds, true)))
            ->all();

        $categories = Category::query()
            ->with(['products' => fn (HasMany $query): HasMany => $query->where('trang_thai', 'dang_ban')->orderBy('id')])
            ->withCount(['products' => fn (Builder $query): Builder => $query->where('trang_thai', 'dang_ban')])
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (Category $category): array => [
                'name' => $category->ten_danh_muc,
                'description' => $category->mo_ta ?? '',
                'count' => $category->products_count,
                'image' => asset('uploads/products/'.($category->products->first()?->hinh_anh ?? 'giay-nike-air-zoom.jpg')),
            ])
            ->all();

        return view('customer.home', compact('featuredProducts', 'categories'));
    }
}
