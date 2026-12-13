@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        {{-- Page Header --}}
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-[13px] font-semibold tracking-[0.18em] text-ink-muted uppercase">
                    <a href="{{ route('landing.index') }}" class="hover:text-accent-red">{{ $isMl ? 'ഹോം' : 'Home' }}</a>
                    <span class="mx-1.5">/</span>
                    <a href="{{ route('shop.index') }}" class="{{ empty($activeCategory) ? 'text-ink' : 'hover:text-accent-red' }}">{{ $isMl ? 'ഷോപ്പ്' : 'Shop' }}</a>
                    @if (!empty($activeParentCategory) && (!isset($activeCategory) || $activeParentCategory->id !== $activeCategory->id))
                        <span class="mx-1.5">/</span>
                        <a href="{{ route('shop.index', ['category' => $activeParentCategory->slug]) }}" class="hover:text-accent-red">{{ $activeParentCategory->localizedName() }}</a>
                    @endif
                    @if (!empty($activeCategory))
                        <span class="mx-1.5">/</span>
                        <span class="text-accent-red">{{ $activeCategory->localizedName() }}</span>
                    @endif
                </p>
                <h1 data-shop-heading class="mt-2 font-display text-2xl font-medium text-ink sm:text-3xl">
                    @if (request('q'))
                        {{ $isMl ? 'തിരയൽ ഫലങ്ങൾ:' : 'Search Results for' }} "{{ request('q') }}"
                    @elseif (!empty($activeCategory))
                        {{ $activeCategory->localizedName() }}
                    @else
                        {{ $isMl ? 'എല്ലാ ഉൽപ്പന്നങ്ങളും' : 'All Products' }}
                    @endif
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs text-ink-muted">
                    <strong data-shop-count class="text-ink">{{ $products->total() }}</strong>
                    {{ $isMl ? 'ഉൽപ്പന്നങ്ങൾ ലഭ്യം' : 'products found' }}
                </span>

                {{-- Desktop Sort --}}
                <select
                    form="shop-desktop-filters"
                    name="sort"
                    data-shop-sort
                    aria-label="Sort products"
                    class="border border-border bg-canvas px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none cursor-pointer"
                >
                    <option value="featured" @selected(request('sort', 'featured') === 'featured')>{{ $isMl ? 'തിരഞ്ഞെടുത്തവ' : 'Sort: Featured' }}</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ $isMl ? 'വില: കുറഞ്ഞത് മുതൽ' : 'Price: Low to High' }}</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ $isMl ? 'വില: കൂടിയത് മുതൽ' : 'Price: High to Low' }}</option>
                    <option value="newest" @selected(request('sort') === 'newest')>{{ $isMl ? 'പുതിയവ' : 'Newest First' }}</option>
                </select>
            </div>
        </div>

        {{-- Mobile Search & Filter Trigger Bar --}}
        <div class="mt-4 flex flex-col gap-3 lg:hidden">
            <form action="{{ route('shop.index') }}" method="GET" class="flex items-center border border-border bg-canvas">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ $content['UI']['search_placeholder'] ?? 'Search products...' }}"
                    class="w-full bg-transparent px-3 py-2.5 text-xs text-ink focus:outline-none"
                >
                <button type="submit" class="bg-ink px-4 py-2.5 text-xs font-semibold text-white">
                    {{ $isMl ? 'തിരയൂ' : 'Search' }}
                </button>
            </form>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    data-open-mobile-filters
                    class="flex flex-1 items-center justify-center gap-2 border border-border bg-surface py-2.5 text-xs font-semibold text-ink cursor-pointer"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z"/></svg>
                    <span>{{ $isMl ? 'ഫിൽട്ടറുകൾ' : 'Filters' }}</span>
                </button>
            </div>
        </div>

        {{-- Main 2-Column Layout --}}
        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[260px_1fr]">
            {{-- Desktop Left Sidebar --}}
            <aside class="hidden lg:block">
                <form id="shop-desktop-filters" data-shop-filter-form action="{{ route('shop.index') }}" method="GET" class="border border-border bg-canvas p-5">
                    @if (request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @include('shop.partials.filters')
                </form>
            </aside>

            {{-- Product Grid --}}
            <div id="shop-grid" class="min-w-0">
                @include('shop.partials.grid')
            </div>
        </div>
    </section>

    {{-- Mobile Filter Drawer / Bottom Sheet --}}
    <div data-mobile-filter-drawer class="fixed inset-0 z-50 hidden lg:hidden" role="dialog" aria-modal="true">
        <div data-close-mobile-filters class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto bg-canvas p-5 shadow-xl">
            <div class="flex items-center justify-between border-b border-border pb-3">
                <h2 class="font-display text-lg font-medium text-ink">{{ $isMl ? 'ഫിൽട്ടറുകൾ' : 'Filter Products' }}</h2>
                <button type="button" data-close-mobile-filters aria-label="Close filters" class="p-1 text-ink">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form data-shop-filter-form action="{{ route('shop.index') }}" method="GET" class="mt-4">
                @if (request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                @include('shop.partials.filters')
                <button type="button" data-close-mobile-filters class="mt-5 w-full bg-ink py-3 text-xs font-semibold text-white">
                    {{ $isMl ? 'ഫലങ്ങൾ കാണൂ' : 'Apply & View Results' }}
                </button>
            </form>
        </div>
    </div>
</x-site-shell>
