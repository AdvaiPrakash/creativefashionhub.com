@push('head')
    <link rel="preload" as="image" type="image/webp" imagesrcset="/images/hero/uniforms-hero-sm.webp 480w, /images/hero/uniforms-hero.webp 900w" imagesizes="(max-width: 640px) 480px, 1200px" fetchpriority="high">
@endpush

<x-site-shell :content="$content">
    {{-- 1. Hero & Category Sidebar --}}
    <x-hero :sidebar="$content['SIDEBAR_CATEGORIES']" :slides="$content['HERO_SLIDES']" :ui="$content['UI'] ?? []" />

    {{-- 2. Best For Your Categories --}}
    <section id="categories" class="mx-auto max-w-7xl px-4 pt-10 pb-14 sm:px-6 lg:px-8">
        <x-reveal class="flex flex-wrap items-baseline gap-3">
            <h2 class="font-display text-xl font-medium text-ink">{{ $content['CATEGORIES_STRIP']['title'] }}</h2>
            <span class="text-xs text-ink-muted">{{ $content['CATEGORIES_STRIP']['subtitle'] }}</span>
        </x-reveal>

        <div class="relative mt-6">
            <button
                type="button"
                data-cat-strip-prev
                aria-label="Scroll categories left"
                class="absolute top-[42%] left-0 z-10 -translate-y-1/2 bg-white/80 p-1.5 text-ink-subtle transition hover:text-ink lg:-left-10 lg:bg-transparent cursor-pointer"
            >
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
            </button>

            <div
                data-cat-strip
                class="no-scrollbar flex gap-3 overflow-x-auto scroll-auto sm:gap-4 cursor-grab active:cursor-grabbing select-none"
            >
                @for ($loopSet = 0; $loopSet < 2; $loopSet++)
                    <div class="flex shrink-0 gap-3 sm:gap-4" @if ($loopSet > 0) aria-hidden="true" @endif>
                        @foreach ($content['CATEGORIES_STRIP']['items'] as $cat)
                            <a
                                href="{{ $cat['url'] }}"
                                @if ($loopSet > 0) tabindex="-1" @endif
                                draggable="false"
                                class="group relative block w-[112px] shrink-0 text-center sm:w-[152px] lg:w-[188px]"
                            >
                                <div class="relative aspect-square overflow-hidden bg-surface">
                                    <x-picture :src="$cat['image']" :alt="$cat['name']" sizes="(max-width: 640px) 160px, 240px" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105 pointer-events-none" />
                                    @if (!empty($cat['badge']))
                                        <span class="absolute top-2 left-2 bg-accent-red px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-white uppercase">
                                            {{ $cat['badge'] }}
                                        </span>
                                    @endif
                                </div>
                                <span class="mt-2.5 block text-xs font-medium text-ink group-hover:text-accent-red">{{ $cat['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endfor
            </div>

            <button
                type="button"
                data-cat-strip-next
                aria-label="Scroll categories right"
                class="absolute top-[42%] right-0 z-10 -translate-y-1/2 bg-white/80 p-1.5 text-ink-subtle transition hover:text-ink lg:-right-10 lg:bg-transparent cursor-pointer"
            >
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    </section>

    {{-- 4. Best Seller Products --}}
    <section id="best-sellers" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <x-reveal class="mx-auto max-w-xl text-center">
            <h2 class="font-display text-2xl font-medium text-ink sm:text-3xl">{{ $content['BEST_SELLERS']['title'] }}</h2>
            <p class="mt-2 text-xs leading-relaxed text-ink-muted">{{ $content['BEST_SELLERS']['subtitle'] }}</p>
        </x-reveal>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4">
            @foreach ($content['BEST_SELLERS']['items'] as $product)
                <x-reveal :delay="$loop->index * 60">
                    <x-product-card :product="$product" :ui="$content['UI'] ?? []" />
                </x-reveal>
            @endforeach
        </div>

        <div class="mt-6 flex justify-center gap-1.5 lg:hidden">
            <span class="h-1.5 w-4 bg-ink"></span>
            <span class="h-1.5 w-1.5 bg-border"></span>
            <span class="h-1.5 w-1.5 bg-border"></span>
        </div>

        @if (!empty($content['BRAND_LOGOS']))
            <div class="mt-8 flex flex-wrap items-center justify-center gap-6 border-t border-border/70 pt-6 sm:gap-10">
                @foreach ($content['BRAND_LOGOS'] as $brand)
                    <a href="{{ route('shop.index', ['brand' => $brand['name']]) }}" title="{{ $brand['name'] }}" class="transition-opacity hover:opacity-100 opacity-80">
                        <img
                            src="{{ $brand['image'] }}"
                            alt="{{ $brand['name'] }}"
                            loading="lazy"
                            class="h-5 w-auto max-w-[90px] object-contain mix-blend-multiply sm:h-6 sm:max-w-[110px]"
                        >
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 5. Deal of the Week Full-Background Banner --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        @php($deal = $content['DEAL_OF_THE_WEEK'])
        <x-reveal class="relative overflow-hidden bg-surface-alt lg:min-h-[420px] lg:flex lg:items-center">
            <x-picture :src="$deal['image']" :alt="$deal['alt']" sizes="(max-width: 640px) 480px, 1280px" class="pointer-events-none absolute inset-0 h-full w-full object-cover object-[22%_top] lg:object-left" />
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-white/95 via-white/85 to-white/75 lg:hidden"></div>
            <div class="relative z-10 w-full p-6 sm:p-12 lg:ml-auto lg:w-1/2 lg:p-16">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-[13px] font-semibold tracking-[0.2em] text-ink-muted uppercase">{{ $deal['eyebrow'] }}</span>
                    @if (!empty($deal['brand_logo']))
                        <span class="text-border">|</span>
                        <x-picture :src="$deal['brand_logo']" :alt="$deal['brand'] ?? 'ACTION'" sizes="110px" class="h-6 w-auto max-w-[110px] object-contain mix-blend-multiply" />
                    @endif
                </div>
                <h2 class="mt-2 font-display text-2xl leading-tight font-medium text-ink sm:text-4xl">{{ $deal['title'] }}</h2>
                <p class="mt-3 max-w-md text-xs leading-relaxed text-ink-muted">{{ $deal['description'] }}</p>

                {{-- Live JS Countdown --}}
                <div data-countdown="{{ $deal['countdown_target'] }}" class="mt-6 flex items-center gap-3 font-display text-2xl font-medium text-ink sm:text-3xl">
                    <span><span data-cd-days>00</span><span class="ml-0.5 text-sm text-ink-muted">d</span></span>
                    <span class="text-ink-subtle">:</span>
                    <span><span data-cd-hours>00</span><span class="ml-0.5 text-sm text-ink-muted">h</span></span>
                    <span class="text-ink-subtle">:</span>
                    <span><span data-cd-mins>00</span><span class="ml-0.5 text-sm text-ink-muted">m</span></span>
                    <span class="text-ink-subtle">:</span>
                    <span><span data-cd-secs>00</span><span class="ml-0.5 text-sm text-ink-muted">s</span></span>
                </div>

                <div class="mt-6">
                    <a href="{{ $deal['cta_url'] }}" class="inline-block w-full border border-border bg-white px-6 py-2.5 text-center text-xs font-semibold text-ink transition hover:border-ink hover:bg-ink hover:text-white sm:w-auto">
                        {{ $deal['cta_label'] }}
                    </a>
                </div>

                <p class="mt-6 text-[14px] text-ink-muted">
                    {{ $deal['expiry_prefix'] }}
                    <span class="mx-1 bg-highlight-yellow px-1.5 py-0.5 font-semibold text-ink">{{ $deal['expiry_date'] }}</span>
                    <strong class="font-semibold text-ink">{{ $deal['expiry_suffix'] }}</strong>
                </p>
            </div>
        </x-reveal>
    </section>

    {{-- 6. Featured Products --}}
    <section id="featured-products" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <x-reveal class="flex flex-col justify-between gap-4 border-b border-border pb-4 sm:flex-row sm:items-end">
            <h2 class="font-display text-2xl font-medium text-ink">{{ $content['FEATURED_PRODUCTS']['title'] }}</h2>
            <p class="max-w-lg text-xs leading-relaxed text-ink-muted">{{ $content['FEATURED_PRODUCTS']['subtitle'] }}</p>
        </x-reveal>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4">
            @foreach ($content['FEATURED_PRODUCTS']['items'] as $product)
                <x-reveal :delay="$loop->index * 60">
                    <x-product-card :product="$product" :ui="$content['UI'] ?? []" />
                </x-reveal>
            @endforeach
        </div>

        <div class="mt-6 flex justify-center gap-1.5 lg:hidden">
            <span class="h-1.5 w-4 bg-ink"></span>
            <span class="h-1.5 w-1.5 bg-border"></span>
            <span class="h-1.5 w-1.5 bg-border"></span>
        </div>
    </section>

    {{-- 7. 2-Card Promo Bento Grid 2 --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ($content['PROMO_BENTO_2'] as $card)
                <x-reveal :delay="$loop->index * 80" class="group relative overflow-hidden bg-surface min-h-[260px]">
                    <x-picture :src="$card['image']" :alt="$card['alt']" sizes="(max-width: 640px) 480px, 600px" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-y-0 left-0 flex max-w-xs flex-col justify-center p-8">
                        <span class="text-[13px] font-semibold tracking-widest text-ink-muted uppercase">{{ $card['eyebrow'] }}</span>
                        <h3 class="mt-1.5 font-display text-2xl leading-snug font-medium text-ink">{{ $card['title'] }}</h3>
                        <p class="mt-1 text-xs text-ink-muted">{{ $card['description'] }}</p>
                        <a href="{{ $card['url'] }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-ink hover:text-accent-red">
                            {{ $card['cta'] }}
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </a>
                    </div>
                </x-reveal>
            @endforeach
        </div>
    </section>

    {{-- 9. Latest Buyers Reviews --}}
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
        <x-reveal class="mx-auto max-w-xl text-center">
            <h2 class="font-display text-2xl font-medium text-ink sm:text-3xl">{{ $content['REVIEWS']['title'] }}</h2>
            <p class="mt-2 text-xs text-ink-muted">{{ $content['REVIEWS']['subtitle'] }}</p>
        </x-reveal>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ($content['REVIEWS']['items'] as $review)
                <x-reveal :delay="$loop->index * 70" class="{{ $loop->index > 0 ? 'hidden md:block' : '' }} border border-border/60 bg-canvas p-6 text-center">
                    <div class="flex justify-center gap-0.5 text-accent-red">
                        @for ($i = 0; $i < $review['rating']; $i++)
                            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="mt-3 text-xs leading-relaxed text-ink">{{ $review['quote'] }}</p>
                    <p class="mt-3 text-[14px] font-medium text-ink-subtle">{{ $review['author'] }}</p>
                </x-reveal>
            @endforeach
        </div>

        <div class="mt-5 flex justify-center gap-1.5 md:hidden">
            <span class="h-1.5 w-4 bg-ink"></span>
            <span class="h-1.5 w-1.5 bg-border"></span>
            <span class="h-1.5 w-1.5 bg-border"></span>
        </div>
    </section>

    {{-- 10. Brand Logos Strip (Slow Infinite Marquee) --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden border-y border-border py-8">
            <div class="brand-marquee-track items-center">
                @for ($loopSet = 0; $loopSet < 4; $loopSet++)
                    <div class="flex shrink-0 items-center" @if ($loopSet > 0) aria-hidden="true" @endif>
                        @foreach ($content['BRAND_LOGOS'] as $brand)
                            <div class="flex items-center justify-center px-8 sm:px-12">
                                <img
                                    src="{{ $brand['image'] }}"
                                    alt="{{ $brand['name'] }}"
                                    class="h-9 w-auto max-w-[140px] object-contain mix-blend-multiply opacity-80 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0 sm:h-11 sm:max-w-[160px]"
                                    loading="lazy"
                                >
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- 11. Don't Miss The Last Deals + Coupon Banner --}}
    <section id="last-deals" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <x-reveal class="flex flex-col justify-between gap-4 border-b border-border pb-4 sm:flex-row sm:items-end">
            <h2 class="font-display text-2xl font-medium text-ink">{{ $content['LAST_DEALS']['title'] }}</h2>
            <p class="max-w-lg text-xs text-ink-muted">{{ $content['LAST_DEALS']['subtitle'] }}</p>
        </x-reveal>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
            @foreach ($content['LAST_DEALS']['items'] as $deal)
                @php($total = max(1, $deal['available'] + $deal['sold']))
                @php($pct = round(($deal['sold'] / $total) * 100))
                <x-reveal :delay="$loop->index * 80" class="grid grid-cols-1 gap-5 border border-border p-4 sm:grid-cols-[200px_1fr]">
                    <div class="relative aspect-[3/4] overflow-hidden bg-surface">
                        <x-picture :src="$deal['image']" :alt="$deal['title']" sizes="(max-width: 640px) 240px, 400px" class="h-full w-full object-cover" />
                        <span class="absolute top-2.5 left-2.5 bg-white px-2 py-0.5 text-[14px] font-semibold text-accent-green">
                            {{ $deal['discount'] }}
                        </span>
                    </div>

                    <div class="flex flex-col justify-center py-2">
                        <h3 class="font-display text-base font-medium text-ink">{{ $deal['title'] }}</h3>
                        <div class="mt-1 flex items-center gap-2 text-sm">
                            @if (!empty($deal['old_price']))
                                <span class="text-ink-subtle line-through">{{ $deal['old_price'] }}</span>
                            @endif
                            <span class="font-semibold text-accent-red">{{ $deal['price'] }}</span>
                        </div>

                        <div class="mt-2 flex items-center gap-1.5 text-xs">
                            <div class="flex text-accent-gold">
                                @for ($i = 0; $i < $deal['rating']; $i++)
                                    <svg class="h-3 w-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-[14px] text-ink-muted">{{ $deal['reviews'] }} {{ $deal['reviews'] === 1 ? ($content['UI']['review_singular'] ?? 'review') : ($content['UI']['review_plural'] ?? 'reviews') }}</span>
                        </div>

                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">{{ $deal['description'] }}</p>

                        <div class="mt-3">
                            <span class="text-[14px] text-ink-muted">{{ $content['UI']['offer_end_in'] ?? 'Offer end in:' }}</span>
                            <div data-countdown="{{ $deal['countdown'] }}" class="mt-1.5 flex items-center gap-1.5 text-xs font-semibold text-ink">
                                <span data-cd-days class="border border-border bg-surface px-2 py-1">00</span>
                                <span>:</span>
                                <span data-cd-hours class="border border-border bg-surface px-2 py-1">00</span>
                                <span>:</span>
                                <span data-cd-mins class="border border-border bg-surface px-2 py-1">00</span>
                                <span>:</span>
                                <span data-cd-secs class="border border-border bg-surface px-2 py-1">00</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="h-1.5 w-full overflow-hidden bg-surface-alt">
                                <div class="h-full bg-accent-red" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between text-[14px] text-ink-muted">
                                <span>{{ $content['UI']['available'] ?? 'Available:' }} <strong class="text-ink">{{ $deal['available'] }}</strong></span>
                                <span>{{ $content['UI']['sold'] ?? 'Sold:' }} <strong class="text-ink">{{ $deal['sold'] }}</strong></span>
                            </div>
                        </div>
                    </div>
                </x-reveal>
            @endforeach
        </div>

        {{-- Coupon Code Banner --}}
        @php($coupon = $content['LAST_DEALS']['coupon'])
        <div class="mt-6 flex flex-col items-center justify-center gap-2.5 bg-coupon-bg px-4 py-4 text-center text-xs sm:flex-row sm:gap-3 sm:py-3.5">
            <span class="font-medium text-accent-red">{{ $coupon['prefix'] }}</span>
            <button
                type="button"
                data-copy-code="{{ $coupon['code'] }}"
                class="border border-dashed border-accent-red/50 bg-white px-2.5 py-1 font-bold tracking-wider text-accent-red transition hover:bg-accent-red hover:text-white cursor-pointer"
            >
                {{ $coupon['code'] }}
            </button>
            <span class="text-ink-muted">{{ $coupon['suffix'] }}</span>
        </div>
    </section>

    {{-- 12. Our Latest News --}}
    <section id="latest-news" class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
        <x-reveal class="mx-auto max-w-xl text-center">
            <h2 class="font-display text-2xl font-medium text-ink sm:text-3xl">{{ $content['LATEST_NEWS']['title'] }}</h2>
            <p class="mt-2 text-xs text-ink-muted">{{ $content['LATEST_NEWS']['subtitle'] }}</p>
        </x-reveal>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ($content['LATEST_NEWS']['items'] as $post)
                <x-reveal :delay="$loop->index * 70" class="group">
                    <a href="{{ $post['url'] }}" class="block overflow-hidden bg-surface">
                        <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </a>
                    <div class="pt-4">
                        <div class="text-[13px] font-semibold tracking-wider text-ink-muted uppercase">
                            <span>{{ $post['category'] }}</span>
                            <span class="mx-1.5 text-ink-subtle">—</span>
                            <span class="font-normal">{{ $post['date'] }}</span>
                        </div>
                        <h3 class="mt-1.5 font-display text-base font-medium text-ink group-hover:text-accent-red">
                            <a href="{{ $post['url'] }}">{{ $post['title'] }}</a>
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">{{ $post['excerpt'] }}</p>
                    </div>
                </x-reveal>
            @endforeach
        </div>
    </section>
    {{-- 13. 4-Column Service Highlights Strip (Bottom) --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 pb-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 border-t border-border pt-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($content['SERVICE_HIGHLIGHTS'] as $item)
                <x-reveal :delay="$loop->index * 60" class="flex items-start gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center bg-surface text-ink">
                        @if ($item['icon'] === 'truck')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        @elseif ($item['icon'] === 'shield')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        @elseif ($item['icon'] === 'headset')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18v-6a9 9 0 0 1 18 0v6"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                        @else
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-0.5 text-xs text-ink-muted">{{ $item['subtitle'] }}</p>
                    </div>
                </x-reveal>
            @endforeach
        </div>
    </section>
</x-site-shell>
