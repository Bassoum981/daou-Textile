@props(['product', 'eager' => false])

@php
    /** @var \App\Models\Product $product */
    $url = route('products.show', $product->slug);
@endphp

<article class="group relative flex w-full flex-col">
    <a href="{{ $url }}" class="relative block overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand" tabindex="-1" aria-hidden="true">
        <x-product-image :media="$product->coverImage()" :alt="$product->name" :eager="$eager" />

        @unless ($product->isAvailable())
            <span class="absolute top-3 left-3 bg-white/90 px-2.5 py-1 text-[0.62rem] font-medium tracking-[0.2em] text-ink uppercase">Épuisé</span>
        @endunless
    </a>

    <div class="flex flex-1 flex-col items-center gap-1.5 pt-5 text-center">
        <p class="text-[0.62rem] tracking-[0.25em] text-muted uppercase dark:text-neutral-400">{{ $product->category->name }}</p>
        <h3 class="font-display text-[0.95rem] leading-snug font-semibold tracking-[0.03em] sm:text-base">
            <a href="{{ $url }}" class="transition after:absolute after:inset-0 hover:text-neutral-500 focus-visible:outline-2 focus-visible:outline-brand">{{ $product->name }}</a>
        </h3>
        <p @class(['text-sm', 'text-neutral-700 dark:text-neutral-300' => ! $product->isPriceOnRequest(), 'text-muted italic dark:text-neutral-400' => $product->isPriceOnRequest()])>
            {{ $product->formattedPrice() }}
        </p>

        @if ($product->isAvailable())
            <a
                href="{{ route('whatsapp.order', ['product' => $product, 'source' => 'product_card']) }}"
                rel="nofollow"
                class="relative z-10 mt-auto pt-3 text-[0.62rem] font-medium tracking-[0.22em] text-neutral-500 uppercase transition hover:text-brand-dark dark:text-neutral-400 dark:hover:text-brand"
            >Commander<span class="sr-only"> {{ $product->name }} sur WhatsApp</span></a>
        @endif
    </div>
</article>
