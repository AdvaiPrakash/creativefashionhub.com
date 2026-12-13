@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-[14px] text-ink-muted">
            <a href="{{ route('landing.index') }}" class="hover:text-accent-red">{{ $isMl ? 'ഹോം' : 'Home' }}</a>
            <span class="mx-1.5">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-accent-red">{{ $isMl ? 'ഷോപ്പ്' : 'Shop' }}</a>
            @if (!empty($activeParentCategory) && (!isset($activeCategory) || $activeParentCategory->id !== $activeCategory->id))
                <span class="mx-1.5">/</span>
                <a href="{{ route('shop.index', ['category' => $activeParentCategory->slug]) }}" class="hover:text-accent-red">{{ $activeParentCategory->localizedName() }}</a>
            @endif
            @if (!empty($activeCategory))
                <span class="mx-1.5">/</span>
                <a href="{{ route('shop.index', ['category' => $activeCategory->slug]) }}" class="hover:text-accent-red">{{ $activeCategory->localizedName() }}</a>
            @endif
            <span class="mx-1.5">/</span>
            <span class="text-ink">{{ $product->localizedName() }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-12">
            {{-- Product Image --}}
            <div class="relative aspect-[3/4] overflow-hidden bg-surface">
                <x-picture :src="$product->image" :alt="$product->localizedName()" :eager="true" sizes="(max-width: 640px) 480px, 700px" class="h-full w-full object-cover" />
                @if ($product->discount_label)
                    <span class="absolute top-4 left-4 bg-white px-2.5 py-1 text-xs font-semibold text-accent-green shadow-xs">
                        {{ $product->discount_label }}
                    </span>
                @endif
            </div>

            {{-- Product Info --}}
            <div class="flex flex-col justify-center">
                <div class="flex items-center gap-3">
                    @if ($product->brand_logo)
                        <img src="{{ $product->brand_logo }}" alt="{{ $product->brand }}" class="h-6 w-auto max-w-[100px] object-contain mix-blend-multiply">
                    @else
                        <span class="text-xs font-semibold tracking-widest text-ink-muted uppercase">{{ $product->brand }}</span>
                    @endif
                    <span class="text-xs font-semibold {{ $product->in_stock ? 'text-accent-green' : 'text-accent-red' }}">
                        {{ $product->in_stock ? ($isMl ? 'സ്റ്റോക്കിലുണ്ട്' : 'In Stock') : ($isMl ? 'സ്റ്റോക്കില്ല' : 'Out of Stock') }}
                    </span>
                </div>

                <h1 class="mt-3 font-display text-2xl font-medium text-ink sm:text-3xl">
                    {{ $product->localizedName() }}
                </h1>

                {{-- Rating --}}
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <div class="flex text-accent-gold">
                        @for ($i = 0; $i < $product->rating; $i++)
                            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="text-ink-muted">({{ $product->reviews_count }} {{ $isMl ? 'റിവ്യൂകൾ' : 'reviews' }})</span>
                </div>

                {{-- Price --}}
                <div class="mt-4 flex items-baseline gap-3">
                    <span class="font-display text-2xl font-semibold text-ink">{{ $product->formattedPrice() }}</span>
                    @if ($product->formattedOldPrice())
                        <span class="text-base text-ink-subtle line-through">{{ $product->formattedOldPrice() }}</span>
                    @endif
                </div>

                <p class="mt-4 text-sm leading-relaxed text-ink-muted">
                    {{ $product->localizedDescription() }}
                </p>

                {{-- Size & Add/Quick Buy Form --}}
                <form action="{{ route('cart.add') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <span class="block text-xs font-semibold tracking-wider text-ink uppercase">
                            {{ $isMl ? 'സൈസ് തിരഞ്ഞെടുക്കൂ' : 'Select Size' }}
                        </span>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($product->sizes ?? ['S', 'M', 'L', 'XL'] as $idx => $sz)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $sz }}" class="peer sr-only" @checked($idx === 0)>
                                    <span class="inline-block border border-border px-4 py-2 text-xs font-semibold text-ink peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white">
                                        {{ $sz }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        @if ($product->in_stock && $product->stock > 0)
                            <button
                                type="submit"
                                name="action"
                                value="cart"
                                class="flex-1 border border-ink bg-canvas py-3 text-xs font-semibold text-ink transition hover:bg-ink hover:text-white cursor-pointer"
                            >
                                {{ $isMl ? 'കാർട്ടിലേക്ക് ചേർക്കൂ' : 'Add to Cart' }}
                            </button>
                            <button
                                type="submit"
                                name="action"
                                value="buy_now"
                                class="flex-1 border border-ink bg-ink py-3 text-xs font-semibold text-white transition hover:bg-ink/90 cursor-pointer"
                            >
                                {{ $content['UI']['quick_add'] ?? 'Quick Buy' }}
                            </button>
                        @else
                            <button
                                type="button"
                                disabled
                                class="flex-1 cursor-not-allowed border border-border bg-surface py-3 text-xs font-semibold text-ink-muted"
                            >
                                {{ $isMl ? 'സ്റ്റോക്കില്ല' : 'Out of Stock' }}
                            </button>
                        @endif

                        @php($isWishlisted = in_array($product->id, $wishlistIds ?? [], true))
                        <button
                            type="button"
                            data-wishlist-toggle
                            data-product-id="{{ $product->id }}"
                            aria-pressed="{{ $isWishlisted ? 'true' : 'false' }}"
                            aria-label="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}"
                            class="inline-flex items-center justify-center gap-2 border px-4 py-3 text-xs font-semibold transition cursor-pointer {{ $isWishlisted ? 'border-accent-red text-accent-red bg-surface' : 'border-border text-ink hover:border-accent-red hover:text-accent-red' }}"
                        >
                            <svg class="h-4 w-4" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            <span>{{ $isWishlisted ? ($isMl ? 'വിഷ്‌ലിസ്റ്റിൽ' : 'Saved') : ($isMl ? 'സേവ്' : 'Wishlist') }}</span>
                        </button>
                    </div>
                </form>

                @if ($product->is_customizable)
                    <a
                        href="{{ route('customisation.index', ['product' => $product->slug]) }}"
                        class="mt-3 inline-flex items-center justify-center gap-2 border border-border bg-surface py-3 text-xs font-semibold text-ink transition hover:border-ink"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>
                        <span>{{ $isMl ? 'അളവുകൾ നൽകി കസ്റ്റമൈസ് ചെയ്യൂ' : 'Customise Fit & Measurements' }}</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Related Products --}}
        @if ($related->isNotEmpty())
            <div class="mt-16 border-t border-border pt-12">
                <h2 class="font-display text-2xl font-medium text-ink">
                    {{ $isMl ? 'നിങ്ങൾക്ക് ഇഷ്ടപ്പെട്ടേക്കാവുന്നവ' : 'You May Also Like' }}
                </h2>
                <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item->toCardArray()" :ui="$content['UI'] ?? []" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-site-shell>
