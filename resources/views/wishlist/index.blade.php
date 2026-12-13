@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <div class="flex flex-col justify-between gap-3 border-b border-border pb-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-[13px] font-semibold tracking-[0.18em] text-ink-muted uppercase">
                    <a href="{{ route('landing.index') }}" class="hover:text-accent-red">{{ $isMl ? 'ഹോം' : 'Home' }}</a>
                    <span class="mx-1.5">/</span>
                    <span class="text-accent-red">{{ $isMl ? 'വിഷ്‌ലിസ്റ്റ്' : 'Wishlist' }}</span>
                </p>
                <h1 class="mt-2 font-display text-2xl font-medium text-ink sm:text-3xl">
                    {{ $isMl ? 'നിങ്ങളുടെ വിഷ്‌ലിസ്റ്റ്' : 'My Wishlist' }}
                </h1>
            </div>
            <span class="text-xs text-ink-muted">
                <strong class="text-ink">{{ $products->count() }}</strong> {{ $isMl ? 'ഉൽപ്പന്നങ്ങൾ' : 'saved items' }}
            </span>
        </div>

        @if (session('wishlist_success'))
            <div class="mt-5 border border-accent-green bg-surface px-4 py-3 text-xs font-medium text-accent-green">
                {{ session('wishlist_success') }}
            </div>
        @endif
        @if (session('wishlist_error'))
            <div class="mt-5 border border-accent-red bg-coupon-bg px-4 py-3 text-xs font-medium text-accent-red">
                {{ session('wishlist_error') }}
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="mt-8 border border-border bg-surface/50 px-6 py-16 text-center">
                <p class="font-display text-lg text-ink">{{ $isMl ? 'നിങ്ങളുടെ വിഷ്‌ലിസ്റ്റ് ശൂന്യമാണ്.' : 'Your wishlist is empty.' }}</p>
                <p class="mt-2 text-xs text-ink-muted">{{ $isMl ? 'ഇഷ്ടപ്പെട്ട ഉൽപ്പന്നങ്ങൾ സേവ് ചെയ്യാൻ ഹൃദയ ഐക്കണിൽ ക്ലിക്ക് ചെയ്യുക.' : 'Tap the heart icon on any product to save your favorites here.' }}</p>
                <a href="{{ route('shop.index') }}" class="mt-6 inline-block border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                    {{ $isMl ? 'ഷോപ്പിലേക്ക് പോകൂ' : 'Browse Shop' }}
                </a>
            </div>
        @else
            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    @php($inStock = $product->in_stock && $product->stock > 0)
                    <article class="flex flex-col border border-border bg-canvas">
                        <a href="{{ route('shop.show', $product->slug) }}" class="relative aspect-[3/4] overflow-hidden bg-surface">
                            <img src="{{ $product->image }}" alt="{{ $product->localizedName() }}" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105">
                            @if (!$inStock)
                                <span class="absolute top-2.5 left-2.5 bg-accent-red px-2 py-0.5 text-[10px] font-bold tracking-wider text-white uppercase">
                                    Out of Stock
                                </span>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col justify-between p-4">
                            <div>
                                <a href="{{ route('shop.show', $product->slug) }}" class="line-clamp-1 font-display text-base font-medium text-ink hover:text-accent-red">
                                    {{ $product->localizedName() }}
                                </a>
                                <p class="mt-1 text-sm font-semibold text-ink">{{ $product->formattedPrice() }}</p>
                            </div>

                            <div class="mt-4 flex flex-col gap-2">
                                <form action="{{ route('wishlist.moveToCart') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="size" value="{{ $product->sizes[0] ?? 'M' }}">
                                    <button
                                        type="submit"
                                        @disabled(!$inStock)
                                        class="w-full border border-ink bg-ink py-2 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink disabled:cursor-not-allowed disabled:border-border disabled:bg-surface disabled:text-ink-muted cursor-pointer"
                                    >
                                        {{ $inStock ? ($isMl ? 'കാർട്ടിലേക്ക് മാറ്റൂ' : 'Move to Cart') : ($isMl ? 'സ്റ്റോക്കില്ല' : 'Out of Stock') }}
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="w-full border border-border bg-canvas py-2 text-xs font-medium text-ink-muted transition hover:border-accent-red hover:text-accent-red cursor-pointer">
                                        {{ $isMl ? 'നീക്കം ചെയ്യൂ' : 'Remove' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-site-shell>
