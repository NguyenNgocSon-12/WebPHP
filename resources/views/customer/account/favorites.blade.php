@extends('layouts.storefront')

@section('title', 'Sản phẩm yêu thích | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Tài khoản" title="Sản phẩm yêu thích" description="Danh sách được lưu trong tài khoản của bạn." />
    <section class="site-container py-10 sm:py-14">
        @if ($products === [])
            <div class="border border-line bg-white p-12 text-center"><i data-lucide="heart" class="mx-auto size-10 text-neutral-400"></i><h2 class="mt-4 text-xl font-black">Chưa có sản phẩm yêu thích</h2><a href="{{ route('products.index') }}" class="btn-primary mt-6">Khám phá sản phẩm</a></div>
        @else
            <div class="grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-4 lg:gap-6">@foreach ($products as $product)<x-storefront.product-card :product="$product" />@endforeach</div>
        @endif
    </section>
@endsection
