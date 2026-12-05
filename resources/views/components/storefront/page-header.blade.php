@props(['eyebrow', 'title', 'description' => null])

<section class="border-b border-line bg-bone">
    <div class="site-container py-10 sm:py-14 lg:py-18">
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1 class="mt-5 max-w-5xl font-display text-4xl leading-[0.95] font-black tracking-[-0.055em] uppercase sm:text-6xl lg:text-7xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-5 max-w-2xl text-base leading-7 text-neutral-600 sm:text-lg">{{ $description }}</p>
        @endif
    </div>
</section>
