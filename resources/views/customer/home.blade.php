@extends('layouts.storefront')

@section('title', 'MOVE+ SPORT | Cửa hàng đồ thể thao')

@section('content')
    <section class="hero-stage relative isolate overflow-hidden bg-ink text-white">
        <img
            src="{{ asset('images/move-plus-hero-v2.webp') }}"
            alt="Vận động viên bứt tốc trong trang phục thể thao màu đen"
            class="absolute inset-0 size-full object-cover object-[68%_center] sm:object-[62%_center] lg:object-center"
            width="1672"
            height="941"
            fetchpriority="high"
        >
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(5,5,5,.98)_0%,rgba(5,5,5,.88)_30%,rgba(5,5,5,.34)_60%,rgba(5,5,5,.08)_100%)] max-lg:bg-[linear-gradient(180deg,rgba(5,5,5,.8)_0%,rgba(5,5,5,.25)_42%,rgba(5,5,5,.94)_100%)]"></div>
        <div class="absolute inset-0 opacity-20 [background-image:linear-gradient(rgba(255,255,255,.12)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.12)_1px,transparent_1px)] [background-size:64px_64px]" aria-hidden="true"></div>

        <div class="site-container relative flex min-h-[calc(100svh-106px)] flex-col justify-end py-10 sm:py-14 lg:min-h-[44rem] lg:justify-center lg:py-24">
            <div class="max-w-3xl">
                <p class="eyebrow text-white/75">Bộ sưu tập hiệu năng / 2026</p>
                <h1 class="display-title mt-6 max-w-[9ch]">
                    <span class="block">Vượt mọi</span>
                    <span class="mt-[0.06em] block text-move-orange">giới hạn.</span>
                </h1>
                <p class="mt-7 max-w-xl text-base leading-7 text-white/75 sm:text-lg">
                    Trang bị đúng. Chuyển động mạnh. MOVE+ đồng hành từ kilomet đầu tiên đến khoảnh khắc bạn phá kỷ lục của chính mình.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('products.index') }}" class="btn-primary">
                        Mua sắm ngay
                        <i data-lucide="arrow-up-right" class="size-4"></i>
                    </a>
                    <a href="#featured" class="inline-flex min-h-12 items-center justify-center gap-2 border border-white/35 bg-black/10 px-6 py-3 text-sm font-bold tracking-wide uppercase backdrop-blur-sm transition-colors hover:border-white hover:bg-white hover:text-ink">
                        Xem sản phẩm nổi bật
                    </a>
                </div>
            </div>

            <div class="mt-10 grid max-w-2xl grid-cols-3 border-y border-white/20 bg-black/10 backdrop-blur-sm lg:absolute lg:bottom-10 lg:left-8 lg:mt-0 lg:w-[38rem]">
                <div class="px-3 py-4 sm:px-5"><p class="text-xl font-black tabular-nums sm:text-2xl">80+</p><p class="mt-1 text-[11px] leading-4 text-white/55 sm:text-xs">Sản phẩm chọn lọc</p></div>
                <div class="border-x border-white/20 px-3 py-4 sm:px-5"><p class="text-xl font-black tabular-nums sm:text-2xl">30</p><p class="mt-1 text-[11px] leading-4 text-white/55 sm:text-xs">Ngày đổi trả</p></div>
                <div class="px-3 py-4 sm:px-5"><p class="text-xl font-black tabular-nums sm:text-2xl">4.9/5</p><p class="mt-1 text-[11px] leading-4 text-white/55 sm:text-xs">Từ cộng đồng</p></div>
            </div>

            <div class="absolute right-4 bottom-4 hidden items-center gap-3 text-[10px] font-bold tracking-[0.18em] uppercase lg:flex">
                <span>Cuộn để khám phá</span>
                <span class="flex size-9 items-center justify-center rounded-full border border-white/35"><i data-lucide="arrow-down" class="size-4"></i></span>
            </div>
        </div>
    </section>

    <div class="overflow-hidden border-b border-ink bg-move-orange py-3 text-ink" aria-label="Tinh thần MOVE+">
        <div class="ticker-track flex min-w-max items-center gap-8 text-sm font-black tracking-[0.16em] uppercase sm:text-base">
            @foreach (range(1, 4) as $iteration)
                <span>Run farther</span><span aria-hidden="true">＋</span><span>Train stronger</span><span aria-hidden="true">＋</span><span>Move every day</span><span aria-hidden="true">＋</span>
            @endforeach
        </div>
    </div>

    <section class="site-container py-16 sm:py-20 lg:py-24">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Chọn sân chơi</p>
                <h2 class="section-title mt-5">Mọi chuyển động.<br>Một điểm đến.</h2>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex min-h-11 items-center gap-2 self-start text-sm font-bold uppercase hover:text-move-orange sm:self-auto">Xem tất cả <i data-lucide="arrow-right" class="size-4"></i></a>
        </div>

        <div class="mt-10 grid gap-px bg-ink md:grid-cols-12">
            @foreach ($categories as $index => $category)
                <a
                    href="{{ route('products.index', ['category' => $category['name']]) }}"
                    @class([
                        'group relative min-h-[24rem] overflow-hidden bg-neutral-900 lg:min-h-[31rem]',
                        'md:col-span-5' => $index === 0,
                        'md:col-span-4' => $index === 1,
                        'md:col-span-3' => $index === 2,
                    ])
                >
                    <img src="{{ $category['image'] }}" alt="{{ $category['name'] }}" class="absolute inset-0 size-full object-cover opacity-75 motion-safe:transition motion-safe:duration-700 motion-safe:ease-move group-hover:scale-105 group-hover:opacity-55" loading="lazy" width="700" height="850">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-black/20"></div>
                    <div class="absolute inset-0 flex flex-col justify-between p-6 text-white">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold tracking-[0.16em]">0{{ $index + 1 }} / {{ $category['count'] }} ITEMS</span>
                            <span class="flex size-11 items-center justify-center rounded-full border border-white/45 bg-black/10 backdrop-blur-sm motion-safe:transition group-hover:border-move-orange group-hover:bg-move-orange"><i data-lucide="arrow-up-right" class="size-4"></i></span>
                        </div>
                        <div>
                            <p class="text-sm text-neutral-300">{{ $category['description'] }}</p>
                            <h3 class="mt-2 text-4xl font-black tracking-[-0.05em] uppercase lg:text-5xl">{{ $category['name'] }}</h3>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="featured" class="border-y border-line bg-white py-16 sm:py-20 lg:py-24">
        <div class="site-container">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="eyebrow">Đang dẫn đầu</p>
                    <h2 class="section-title mt-5">Sản phẩm nổi bật</h2>
                </div>
                <a href="{{ route('products.index') }}" class="btn-outline self-start sm:self-auto">Xem bộ sưu tập</a>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <x-storefront.product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-bone py-16 sm:py-20 lg:py-24">
        <div class="site-container grid items-center gap-10 lg:grid-cols-[1.08fr_.92fr] lg:gap-0">
            <div class="relative min-h-[32rem] overflow-hidden bg-ink lg:min-h-[42rem]">
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1400&q=88" alt="Vận động viên tập luyện sức mạnh" class="absolute inset-0 size-full object-cover opacity-80" loading="lazy" width="1000" height="900">
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                <span class="absolute top-5 left-5 bg-move-orange px-3 py-2 text-xs font-bold tracking-[0.14em] text-white uppercase">MOVE+ Journal</span>
                <p class="absolute right-6 bottom-6 left-6 max-w-lg text-2xl leading-tight font-black tracking-[-0.03em] text-white uppercase sm:text-3xl">“Kỷ luật biến mục tiêu thành kết quả.”</p>
            </div>
            <div class="bg-white p-7 sm:p-10 lg:-ml-10 lg:p-14 lg:shadow-lift">
                <p class="eyebrow">Không có đường tắt</p>
                <h2 class="mt-6 font-display text-5xl leading-[0.9] font-black tracking-[-0.06em] uppercase sm:text-6xl">Tập có mục tiêu.<br>Tiến bộ có thật.</h2>
                <p class="mt-6 max-w-xl text-base leading-7 text-neutral-600">Chúng tôi không bán lời hứa. MOVE+ chọn các sản phẩm có chất liệu, phom dáng và hiệu năng phù hợp với nhịp tập luyện thực tế.</p>
                <div class="mt-8 grid gap-5 border-t border-neutral-300 pt-6 sm:grid-cols-2">
                    <div><p class="text-sm font-bold uppercase">Được kiểm chứng</p><p class="mt-2 text-sm leading-6 text-neutral-600">Thông tin rõ ràng, chọn theo môn tập và nhu cầu.</p></div>
                    <div><p class="text-sm font-bold uppercase">Được hỗ trợ</p><p class="mt-2 text-sm leading-6 text-neutral-600">Tư vấn size và đổi trả trong 30 ngày.</p></div>
                </div>
                <a href="{{ route('products.index') }}" class="btn-dark mt-8">Bắt đầu lựa chọn <i data-lucide="arrow-right" class="size-4"></i></a>
            </div>
        </div>
    </section>

    <section class="site-container grid gap-px bg-line py-px sm:grid-cols-3">
        <div class="flex gap-4 bg-paper p-6 sm:p-8"><i data-lucide="truck" class="size-6 shrink-0 text-move-orange"></i><div><h2 class="font-bold">Giao hàng toàn quốc</h2><p class="mt-1 text-sm text-neutral-600">Theo dõi hành trình đơn hàng dễ dàng.</p></div></div>
        <div class="flex gap-4 bg-paper p-6 sm:p-8"><i data-lucide="rotate-ccw" class="size-6 shrink-0 text-move-orange"></i><div><h2 class="font-bold">Đổi trả 30 ngày</h2><p class="mt-1 text-sm text-neutral-600">Đổi size nhanh cho sản phẩm còn nguyên tem.</p></div></div>
        <div class="flex gap-4 bg-paper p-6 sm:p-8"><i data-lucide="shield-check" class="size-6 shrink-0 text-move-orange"></i><div><h2 class="font-bold">Thanh toán an toàn</h2><p class="mt-1 text-sm text-neutral-600">Dữ liệu thanh toán được bảo vệ.</p></div></div>
    </section>
@endsection
