<footer class="border-t-4 border-move-orange bg-ink text-white">
    <div class="site-container grid gap-12 py-14 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr] lg:py-18">
        <div>
            <a href="{{ route('home') }}" class="text-3xl font-black tracking-[-0.06em]">MOVE<span class="text-move-orange">+</span></a>
            <p class="mt-5 max-w-sm text-sm leading-6 text-neutral-400">Đồ thể thao được chọn cho những người luôn tiến về phía trước — dù là kilomet đầu tiên hay mục tiêu tiếp theo.</p>
        </div>
        <div>
            <h2 class="text-xs font-bold tracking-[0.18em] uppercase">Mua sắm</h2>
            <ul class="mt-5 grid gap-3 text-sm text-neutral-400">
                <li><a href="{{ route('products.index') }}" class="hover:text-white">Tất cả sản phẩm</a></li>
                <li><a href="{{ route('products.index', ['q' => 'chạy bộ']) }}" class="hover:text-white">Giày chạy bộ</a></li>
                <li><a href="{{ route('products.index', ['category' => 'Quần áo thể thao']) }}" class="hover:text-white">Trang phục</a></li>
                <li><a href="{{ route('products.index', ['category' => 'Dụng cụ thể thao']) }}" class="hover:text-white">Dụng cụ</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-xs font-bold tracking-[0.18em] uppercase">Hỗ trợ</h2>
            <ul class="mt-5 grid gap-3 text-sm text-neutral-400">
                <li><a href="{{ route('orders.index') }}" class="hover:text-white">Theo dõi đơn hàng</a></li>
                <li><a href="#" class="hover:text-white">Chính sách đổi trả</a></li>
                <li><a href="#" class="hover:text-white">Hướng dẫn chọn size</a></li>
                <li><a href="#" class="hover:text-white">Liên hệ</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-xs font-bold tracking-[0.18em] uppercase">Nhận tin từ MOVE+</h2>
            <p class="mt-5 text-sm leading-6 text-neutral-400">Sản phẩm mới, câu chuyện vận động và ưu đãi đáng chú ý.</p>
            <form novalidate x-data="newsletterForm" @submit.prevent="submit($event)" class="mt-4">
                <div class="flex border-b border-neutral-600 pb-2">
                <label for="newsletter-email" class="sr-only">Email</label>
                <input id="newsletter-email" name="newsletter_email" type="email" required maxlength="191" class="min-w-0 flex-1 bg-transparent text-sm placeholder:text-neutral-600" placeholder="email@domain.com" aria-describedby="newsletter-error" :aria-invalid="error !== ''" @input="error = ''">
                <button type="submit" class="inline-flex size-10 items-center justify-center" aria-label="Đăng ký nhận tin">
                    <i data-lucide="arrow-right" class="size-5"></i>
                </button>
                </div>
                <p id="newsletter-error" x-cloak x-show="error" x-text="error" class="mt-2 text-sm text-red-300" role="alert"></p>
            </form>
        </div>
    </div>
    <div class="border-t border-neutral-800">
        <div class="site-container flex flex-col gap-3 py-5 text-xs text-neutral-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© 2026 MOVE+ SPORT. Đã đăng ký bản quyền.</p>
            <p>Không ngừng chuyển động.</p>
        </div>
    </div>
</footer>
