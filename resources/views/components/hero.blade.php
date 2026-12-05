@props(['sidebar', 'slides', 'ui' => []])

<section class="mx-auto max-w-7xl px-4 pt-2 sm:px-6 lg:px-8 lg:pt-0">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[240px_1fr] lg:items-start">
        {{-- Left Category Sidebar --}}
        <aside data-category-menu class="no-scrollbar hidden bg-canvas lg:block lg:h-[546px] lg:overflow-y-auto lg:border-r lg:border-border">
            <ul class="pb-1.5 text-[16px]">
                @foreach ($sidebar['primary'] as $item)
                    <li>
                        <a href="{{ $item['url'] }}" class="flex items-center justify-between px-4 py-2 text-ink transition-colors hover:bg-surface hover:text-accent-red">
                            <span>{{ $item['label'] }}</span>
                            <span class="flex items-center gap-1.5">
                                @if (!empty($item['badge']))
                                    <span class="px-1.5 py-0.5 text-[13px] font-bold text-white uppercase {{ $item['badge_color'] === 'green' ? 'bg-accent-green' : ($item['badge_color'] === 'red' ? 'bg-accent-red' : 'bg-accent-gold') }}">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                                @if ($item['has_children'])
                                    <svg class="h-3 w-3 text-ink-subtle" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                                @endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="py-1.5 text-[16px]">
                @foreach ($sidebar['secondary'] as $item)
                    <a href="{{ $item['url'] }}" class="flex items-center justify-between px-4 py-2 font-medium text-ink transition-colors hover:bg-surface hover:text-accent-red">
                        <span>{{ $item['label'] }}</span>
                        @if (!empty($item['badge']))
                            <span class="bg-accent-red px-1.5 py-0.5 text-[13px] font-bold text-white uppercase">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </aside>

        {{-- Right Hero Carousel --}}
        <div data-hero-carousel class="relative overflow-hidden bg-surface lg:mt-4">
            @foreach ($slides as $idx => $slide)
                <div data-hero-slide class="{{ $idx === 0 ? 'block' : 'hidden' }} relative h-[215px] sm:h-[390px] lg:h-[530px] w-full">
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['alt'] }}"
                        class="h-full w-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-black/35 via-black/15 to-transparent"></div>

                    <div class="absolute inset-0 flex flex-col justify-center px-6 sm:px-14 lg:px-16">
                        <span class="max-w-2/3 text-[10px] font-bold tracking-[0.18em] text-white/90 uppercase sm:text-[11px] sm:font-semibold lg:text-[13px]">
                            {{ $slide['eyebrow'] }}
                        </span>
                        <h1 class="mt-3 max-w-2/3 font-display text-[22px] leading-[26px] font-medium text-white sm:mt-4 sm:text-[46px] sm:leading-[56px] sm:font-light lg:text-[70px] lg:leading-[85px]">
                            {{ $slide['title'] }}
                        </h1>
                        <div class="mt-5 sm:mt-7">
                            <a
                                href="{{ $slide['cta_url'] }}"
                                class="inline-flex items-center gap-2 text-xs font-bold tracking-wide text-white underline-offset-4 hover:underline sm:font-semibold"
                            >
                                {{ $slide['cta_label'] }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Carousel Controls --}}
            <button
                type="button"
                data-hero-prev
                aria-label="Previous slide"
                class="hidden sm:block absolute top-1/2 left-3 -translate-y-1/2 bg-white/80 p-2 text-ink shadow-xs transition hover:bg-white cursor-pointer"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
            </button>
            <button
                type="button"
                data-hero-next
                aria-label="Next slide"
                class="hidden sm:block absolute top-1/2 right-3 -translate-y-1/2 bg-white/80 p-2 text-ink shadow-xs transition hover:bg-white cursor-pointer"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
            </button>

            {{-- Dots --}}
            <div class="absolute bottom-4 left-1/2 flex -translate-x-1/2 items-center gap-2">
                @foreach ($slides as $idx => $slide)
                    <button
                        type="button"
                        data-hero-dot
                        aria-label="Slide {{ $idx + 1 }}"
                        class="h-2 transition-all cursor-pointer {{ $idx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/50' }}"
                    ></button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Mobile Quick Action Bar (sticky at bottom on mobile) --}}
    <div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-border bg-canvas pt-2.5 pb-[calc(0.625rem+env(safe-area-inset-bottom))] text-center text-[14px] text-ink-muted shadow-[0_-4px_16px_rgba(0,0,0,0.06)] lg:hidden">
        <a href="#best-sellers" class="flex flex-col items-center gap-1 hover:text-ink">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>{{ $ui['mobile_shop'] ?? 'Shop' }}</span>
        </a>
        <a href="#featured-products" class="flex flex-col items-center gap-1 hover:text-ink">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/></svg>
            <span>{{ $ui['mobile_search'] ?? 'Search' }}</span>
        </a>
        <a href="#footer" class="flex flex-col items-center gap-1 hover:text-ink">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>{{ $ui['mobile_account'] ?? 'Account' }}</span>
        </a>
        <button type="button" data-category-toggle class="flex flex-col items-center gap-1 hover:text-ink cursor-pointer">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <span>{{ $ui['mobile_categories'] ?? 'Categories' }}</span>
        </button>
    </div>
</section>
