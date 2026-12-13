@props(['product', 'ui' => []])
@php($productQuery = request('category') ? ['category' => request('category')] : [])
@php($productUrl = !empty($product['slug']) ? route('shop.show', array_merge(['slug' => $product['slug']], $productQuery)) : '#best-sellers')
@php($customUrl = !empty($product['slug']) ? route('customisation.index', ['product' => $product['slug']]) : route('customisation.index'))
@php($isWishlisted = !empty($product['id']) && in_array((int) $product['id'], $wishlistIds ?? [], true))
@php($inStock = ($product['in_stock'] ?? true) && (($product['stock'] ?? 1) > 0))

<article class="group flex h-full flex-col bg-canvas">
    <div class="relative aspect-[3/4] w-full overflow-hidden bg-surface">
        <a href="{{ $productUrl }}" class="block h-full w-full">
            <x-picture
                :src="$product['image']"
                :alt="$product['title']"
                sizes="(max-width: 640px) 240px, 400px"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
        </a>

        {{-- Top-left badges --}}
        <div class="pointer-events-none absolute top-2.5 left-2.5 flex flex-col gap-1 sm:top-3 sm:left-3 sm:gap-1.5">
            @if (!empty($product['discount']))
                <span class="inline-block bg-white px-1.5 py-0.5 text-[13px] font-semibold text-accent-green shadow-xs sm:px-2 sm:text-[14px]">
                    {{ $product['discount'] }}
                </span>
            @endif
            @if (!empty($product['badge']))
                <span class="inline-block bg-ink px-1.5 py-0.5 text-[10px] font-semibold tracking-wider text-white uppercase sm:px-2 sm:text-[13px]">
                    {{ $product['badge'] }}
                </span>
            @endif
            @if (!$inStock)
                <span class="inline-block bg-accent-red px-1.5 py-0.5 text-[10px] font-semibold tracking-wider text-white uppercase sm:px-2 sm:text-[12px]">
                    Out of Stock
                </span>
            @endif
        </div>

        {{-- Top-right quick action icons (wishlist / add to cart / customise scissors) --}}
        <div class="absolute top-2.5 right-2.5 z-10 flex flex-col gap-1.5 sm:top-3 sm:right-3">
            <button
                type="button"
                data-wishlist-toggle
                data-product-id="{{ $product['id'] ?? '' }}"
                aria-pressed="{{ $isWishlisted ? 'true' : 'false' }}"
                aria-label="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}"
                class="flex h-6 w-6 items-center justify-center bg-white/90 shadow-xs transition sm:h-7 sm:w-7 cursor-pointer {{ $isWishlisted ? 'text-accent-red' : 'text-ink hover:bg-ink hover:text-white' }}"
            >
                <svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            </button>

            <button
                type="button"
                data-add-to-cart
                data-product-id="{{ $product['id'] ?? '' }}"
                data-size="{{ $product['sizes'][0] ?? 'M' }}"
                data-price="{{ $product['numeric_price'] ?? 0 }}"
                @if (!$inStock) disabled @endif
                aria-label="{{ $inStock ? 'Quick add to cart' : 'Out of stock' }}"
                title="{{ $inStock ? 'Add to cart' : 'Out of stock' }}"
                class="flex h-6 w-6 items-center justify-center bg-white/90 shadow-xs transition sm:h-7 sm:w-7 {{ $inStock ? 'text-ink hover:bg-ink hover:text-white cursor-pointer' : 'text-ink-subtle opacity-50 cursor-not-allowed' }}"
            >
                <svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            </button>

            @if ($product['is_customizable'] ?? true)
                <a
                    href="{{ $customUrl }}"
                    aria-label="Customise {{ $product['title'] }}"
                    title="Customise this product"
                    class="flex h-6 w-6 items-center justify-center bg-white/90 text-ink shadow-xs transition hover:bg-ink hover:text-white sm:h-7 sm:w-7"
                >
                    <svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>
                </a>
            @endif
        </div>

        {{-- Optional inline countdown overlay (Featured Products) --}}
        @if (!empty($product['countdown']))
            <div
                data-countdown="{{ $product['countdown'] }}"
                class="absolute inset-x-3 bottom-3 flex items-center justify-center gap-1 bg-white/95 px-2 py-1.5 text-[14px] font-semibold text-ink shadow-sm backdrop-blur-xs"
            >
                <span data-cd-days>00</span><span class="text-ink-subtle">d</span>
                <span class="text-ink-subtle">:</span>
                <span data-cd-hours>00</span><span class="text-ink-subtle">h</span>
                <span class="text-ink-subtle">:</span>
                <span data-cd-mins>00</span><span class="text-ink-subtle">m</span>
                <span class="text-ink-subtle">:</span>
                <span data-cd-secs>00</span><span class="text-ink-subtle">s</span>
            </div>
        @elseif (!empty($product['id']) && $inStock)
            {{-- Quick Buy hover button --}}
            <form action="{{ route('cart.add') }}" method="POST" class="absolute inset-x-3 bottom-3 translate-y-2 opacity-0 transition-all duration-200 group-hover:translate-y-0 group-hover:opacity-100">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                <input type="hidden" name="size" value="{{ $product['sizes'][0] ?? 'M' }}">
                <input type="hidden" name="action" value="buy_now">
                <button
                    type="submit"
                    class="w-full bg-ink py-2 text-xs font-medium text-white transition hover:bg-ink/90 cursor-pointer"
                >
                    {{ $ui['quick_add'] ?? 'Quick Buy' }}
                </button>
            </form>
        @else
            <button
                type="button"
                data-add-to-cart
                data-price="{{ $product['numeric_price'] ?? 0 }}"
                class="absolute inset-x-3 bottom-3 translate-y-2 bg-ink py-2 text-xs font-medium text-white opacity-0 transition-all duration-200 hover:bg-ink/90 group-hover:translate-y-0 group-hover:opacity-100 cursor-pointer"
            >
                {{ $ui['quick_add'] ?? 'Quick Buy' }}
            </button>
        @endif
    </div>

    <div class="flex flex-1 flex-col justify-between pt-3">
        <div>
            {{-- Brand Logo & Rating --}}
            <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-1.5">
                    <div class="flex items-center text-accent-gold" aria-label="{{ $product['rating'] }} out of 5 stars">
                        @for ($i = 0; $i < ($product['rating'] ?? 5); $i++)
                            <svg class="h-3 w-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="text-[14px] text-ink-muted">{{ $product['reviews'] }} {{ $product['reviews'] === 1 ? ($ui['review_singular'] ?? 'review') : ($ui['review_plural'] ?? 'reviews') }}</span>
                </div>

                @if (!empty($product['brand_logo']))
                    <img
                        src="{{ $product['brand_logo'] }}"
                        alt="{{ $product['brand'] ?? '' }}"
                        class="h-4 w-auto max-w-[60px] shrink-0 object-contain mix-blend-multiply opacity-85"
                    >
                @endif
            </div>

            {{-- Title --}}
            <h3 class="line-clamp-1 text-[16px] font-medium text-ink transition-colors group-hover:text-accent-red">
                <a href="{{ $productUrl }}">{{ $product['title'] }}</a>
            </h3>
        </div>

        {{-- Price --}}
        <div class="mt-1 flex items-center gap-2 text-[16px]">
            @if (!empty($product['old_price']))
                <span class="text-ink-subtle line-through">{{ $product['old_price'] }}</span>
            @endif
            <span class="font-semibold text-ink">{{ $product['price'] }}</span>
        </div>
    </div>
</article>
