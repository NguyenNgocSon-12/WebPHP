@extends('layouts.storefront')

@section('title', $catalogTitle.' | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Bộ sưu tập 2026" :title="$catalogTitle" description="Tìm kiếm và lọc sản phẩm trực tiếp từ kho MOVE+." />
    <section id="new-arrivals" class="site-container py-10 sm:py-14" x-data="{ filtersOpen: {{ $errors->any() ? 'true' : 'false' }} }">
        <form novalidate method="GET" action="{{ route('products.index') }}">
            <div class="flex flex-col gap-4 border-b border-line pb-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative w-full max-w-xl">
                    <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-neutral-400"></i>
                    <label for="catalog-search" class="sr-only">Tìm sản phẩm</label>
                    <input id="catalog-search" name="q" value="{{ is_string(old('q', request('q'))) ? old('q', request('q')) : '' }}" type="search" class="input-field pl-12" placeholder="Tên, danh mục hoặc thương hiệu">
                        @error('q')
                            <p data-error-for="q" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror

                </div>
                <div class="flex items-center gap-3">
                    <button type="button" class="btn-outline px-4 lg:hidden" @click="filtersOpen = !filtersOpen"><i data-lucide="sliders-horizontal" class="size-4"></i> Bộ lọc</button>
                    <p class="text-sm text-neutral-500"><strong class="text-ink">{{ $products->total() }}</strong> sản phẩm</p>
                    <div><select name="sort" class="min-h-12 border border-line bg-white px-3 text-sm font-semibold" onchange="this.form.submit()" aria-label="Sắp xếp">
                        <option value="featured" @selected(old('sort', request('sort')) === 'featured')>Nổi bật</option>
                        <option value="newest" @selected(old('sort', request('sort')) === 'newest')>Mới nhất</option>
                        <option value="price-asc" @selected(old('sort', request('sort')) === 'price-asc')>Giá tăng dần</option>
                        <option value="price-desc" @selected(old('sort', request('sort')) === 'price-desc')>Giá giảm dần</option>
                    </select>
                        @error('sort')
                            <p data-error-for="sort" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-10 lg:grid-cols-[15rem_minmax(0,1fr)]">
                <aside class="border-b border-line pb-8 lg:block lg:border-r lg:border-b-0 lg:pr-8" :class="filtersOpen ? 'block' : 'hidden lg:block'">
                    <div class="flex items-center justify-between"><h2 class="font-bold uppercase">Bộ lọc</h2><a href="{{ route('products.index') }}" class="text-xs font-bold text-move-orange uppercase">Xóa hết</a></div>
                    <fieldset class="mt-7 border-t border-line pt-6"><legend class="font-bold">Danh mục</legend><div class="mt-4 grid gap-3">
                        @foreach ($categoryOptions as $category)
                            <label class="flex items-center gap-3 text-sm"><input name="categories[]" value="{{ $category }}" type="checkbox" class="size-4 accent-move-orange" @checked(in_array($category, (array) old('categories', request('categories', old('category', request('category')) ? [old('category', request('category'))] : [])), true))>{{ $category }}</label>
                        @endforeach
                    </div>
                        @error('category')
                            <p data-error-for="category" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror


                    @error('categories')
                        <p data-error-for="categories" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror


                    @error('categories.*')
                        <p data-error-for="categories" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                    </fieldset>
                    <fieldset class="mt-7 border-t border-line pt-6"><legend class="font-bold">Thương hiệu</legend><div class="mt-4 grid gap-3">
                        @foreach ($brandOptions as $brand)
                            <label class="flex items-center gap-3 text-sm"><input name="brands[]" value="{{ $brand }}" type="checkbox" class="size-4 accent-move-orange" @checked(in_array($brand, (array) old('brands', request('brands', [])), true))>{{ $brand }}</label>
                        @endforeach
                    </div>
                        @error('brands')
                            <p data-error-for="brands" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror


                    @error('brands.*')
                        <p data-error-for="brands" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                    </fieldset>
                    <div class="mt-7 border-t border-line pt-6">
                        <label for="max-price" class="font-bold">Giá tối đa</label>
                        <input id="max-price" name="max_price" value="{{ is_scalar(old('max_price', request('max_price'))) ? old('max_price', request('max_price')) : '' }}" type="number" min="0" step="50000" class="input-field mt-3" placeholder="Ví dụ: 2000000">
                        @error('max_price')
                            <p data-error-for="max_price" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary mt-6 w-full">Áp dụng bộ lọc</button>
                </aside>
                <div>
                    @if ($products->isEmpty())
                        <div class="border border-line bg-white p-12 text-center"><i data-lucide="search-x" class="mx-auto size-10 text-neutral-400"></i><h2 class="mt-4 text-xl font-black">Không tìm thấy sản phẩm</h2><a href="{{ route('products.index') }}" class="btn-outline mt-6">Xóa bộ lọc</a></div>
                    @else
                        <div class="grid grid-cols-2 gap-x-4 gap-y-10 xl:grid-cols-3 lg:gap-6">@foreach ($products as $product)<x-storefront.product-card :product="$product" />@endforeach</div>

                        @error('page')
                            <p data-error-for="page" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <div class="mt-12">{{ $products->links() }}</div>
                    @endif
                </div>
            </div>
        </form>
    </section>
@endsection
