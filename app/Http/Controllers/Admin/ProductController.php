<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProductRequest;
use App\Http\Requests\Admin\SearchProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SearchProductRequest $request): View
    {
        $query = $request->string('q')->trim()->toString();
        $products = Product::query()
            ->with(['category', 'brand'])
            ->withCount('variants')
            ->withSum('variants', 'so_luong')
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $builder) use ($query): void {
                    $builder->where('ten_san_pham', 'like', "%{$query}%")
                        ->orWhereHas('category', fn (Builder $builder): Builder => $builder->where('ten_danh_muc', 'like', "%{$query}%"));
                });
            })
            ->latest()
            ->get();

        return view('admin.products.index', compact('products', 'query'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.products.create', $this->formOptions());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('hinh_anh');
        $data['slug'] = $this->uniqueSlug($data['ten_san_pham']);

        if ($request->hasFile('hinh_anh')) {
            $data['hinh_anh'] = 'storage/'.$request->file('hinh_anh')->store('products', 'public');
        }

        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã thêm sản phẩm.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', ['product' => $product, ...$this->formOptions()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except('hinh_anh');
        $data['slug'] = $this->uniqueSlug($data['ten_san_pham'], $product);

        if ($request->hasFile('hinh_anh')) {
            if ($product->hinh_anh !== null && str_starts_with($product->hinh_anh, 'storage/')) {
                Storage::disk('public')->delete(Str::after($product->hinh_anh, 'storage/'));
            }

            $data['hinh_anh'] = 'storage/'.$request->file('hinh_anh')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật sản phẩm.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->variants()->exists()) {
            return back()->withErrors(['delete' => 'Không thể xóa sản phẩm đang có biến thể. Hãy xóa các biến thể trước.']);
        }

        if ($product->hinh_anh !== null && str_starts_with($product->hinh_anh, 'storage/')) {
            Storage::disk('public')->delete(Str::after($product->hinh_anh, 'storage/'));
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm.');
    }

    /** @return array{categories: Collection<int, Category>, brands: Collection<int, Brand>} */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('ten_danh_muc')->get(),
            'brands' => Brand::query()->orderBy('ten_thuong_hieu')->get(),
        ];
    }

    private function uniqueSlug(string $name, ?Product $currentProduct = null): string
    {
        $baseSlug = Str::slug($name) ?: 'san-pham';
        $slug = $baseSlug;
        $suffix = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($currentProduct !== null, fn (Builder $query): Builder => $query->whereKeyNot($currentProduct->getKey()))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
