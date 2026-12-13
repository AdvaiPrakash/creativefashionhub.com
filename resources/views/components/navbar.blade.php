@props(['site', 'nav', 'sidebar', 'ui' => []])

<header class="w-full bg-canvas">
    {{-- 1. Top dark announcement bar --}}
    <div class="bg-dark-bar px-4 py-2 text-center text-[12px] font-medium tracking-wider text-white">
        <span>{{ $site['announcement']['text'] }}</span>
        <a href="{{ $site['announcement']['url'] }}" class="ml-1.5 font-semibold underline underline-offset-2 hover:text-gray-300">
            {{ $site['announcement']['cta'] }}
        </a>
    </div>

    {{-- 2. Utility bar (mobile + desktop) --}}
    <div class="flex items-center justify-between border-b border-border bg-canvas px-4 py-1.5 text-[14px] text-ink-muted lg:hidden">
        <a href="#footer" class="truncate hover:text-ink">{{ $site['utility']['order_tracking'] }}</a>
        <select aria-label="Language" data-lang-select class="bg-transparent text-[14px] font-medium text-ink focus:outline-none cursor-pointer">
            @foreach ($site['utility']['languages'] as $code => $label)
                <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="hidden border-b border-border bg-canvas lg:block">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-[14px] text-ink-muted sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-4">
                <div class="inline-flex items-center gap-2.5 text-ink">
                    <a href="{{ $site['utility']['social']['instagram'] ?? '#footer' }}" aria-label="Instagram" class="transition-opacity hover:opacity-75">
                        <x-picture src="/images/icons/instagram.png" alt="Instagram" width="14" height="14" class="h-3.5 w-3.5 object-contain" />
                    </a>
                    <a href="{{ $site['utility']['social']['facebook'] ?? '#footer' }}" aria-label="Facebook" class="transition-opacity hover:opacity-75">
                        <x-picture src="/images/icons/facebook.png" alt="Facebook" width="14" height="14" class="h-3.5 w-3.5 object-contain" />
                    </a>
                    <a href="{{ $site['utility']['social']['linkedin'] ?? '#footer' }}" aria-label="LinkedIn" class="transition-opacity hover:opacity-75">
                        <x-picture src="/images/icons/linkedin.png" alt="LinkedIn" width="14" height="14" class="h-3.5 w-3.5 object-contain" />
                    </a>
                </div>
                <span class="hidden text-border sm:inline">|</span>
                <span class="hidden sm:inline">
                    {{ $site['utility']['shipping_text'] }}
                    <a href="{{ $site['utility']['shipping_url'] }}" class="font-medium text-accent-red hover:underline">
                        {{ $site['utility']['shipping_cta'] }}
                    </a>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <a href="#footer" class="hover:text-ink">{{ $site['utility']['order_tracking'] }}</a>
                <select aria-label="Language" data-lang-select class="bg-transparent text-[14px] font-medium text-ink-muted focus:outline-none cursor-pointer">
                    @foreach ($site['utility']['languages'] as $code => $label)
                        <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- 3. Main header: Logo, Search Bar, Account/Wishlist/Cart --}}
    <div class="border-b border-border">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-4 py-3.5 sm:gap-4 sm:px-6 lg:py-4 lg:px-8">
            {{-- Mobile menu button --}}
            <button type="button" data-category-toggle aria-expanded="false" aria-label="Toggle categories" class="shrink-0 p-1 text-ink hover:bg-surface lg:hidden">
                <svg data-icon-open class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-icon-close class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>

            {{-- Logo (centered on mobile, left on desktop) --}}
            <a href="{{ route('landing.index') }}" class="inline-flex min-w-0 items-center">
                <x-picture :src="$site['word_logo']" :alt="$site['name']" :eager="true" width="190" height="34" class="h-[34px] w-auto max-w-[190px] object-contain sm:max-w-none" />
            </a>

            {{-- Search bar --}}
            <form action="{{ route('shop.index') }}" method="GET" class="hidden max-w-xl flex-1 items-center border border-border bg-canvas md:flex">
                <div class="flex items-center pl-3 text-ink-subtle">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/></svg>
                </div>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ $ui['search_placeholder'] ?? 'Search your favorite product...' }}"
                    class="w-full bg-transparent px-3 py-2 text-xs text-ink placeholder:text-ink-subtle focus:outline-none"
                >
                <select name="category" aria-label="Search Category" class="border-l border-border bg-transparent px-3 py-2 text-xs text-ink-muted focus:outline-none">
                    <option value="">{{ $ui['select_category'] ?? 'Select Category' }}</option>
                    @if (isset($sidebarCategories) && $sidebarCategories->isNotEmpty())
                        @foreach ($sidebarCategories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->localizedName() }}</option>
                        @endforeach
                    @else
                        @foreach ($sidebar['primary'] as $cat)
                            <option value="{{ \Illuminate\Support\Str::slug($cat['label']) }}" @selected(request('category') === \Illuminate\Support\Str::slug($cat['label']))>{{ $cat['label'] }}</option>
                        @endforeach
                    @endif
                </select>
                <button type="submit" aria-label="Search" class="px-3 py-2 text-ink hover:text-accent-red cursor-pointer">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/></svg>
                </button>
            </form>

            {{-- Account, Wishlist, Cart --}}
            @php($authUser = auth()->user())
            <div class="flex shrink-0 items-center gap-3 text-ink sm:gap-4">
                {{-- Desktop Account / Profile --}}
                @if ($authUser)
                    <a
                        href="{{ route('account.index') }}"
                        aria-label="My Account"
                        class="hidden items-center gap-2 text-xs font-medium text-ink transition-colors hover:text-accent-red lg:inline-flex"
                    >
                        @if ($authUser->avatar)
                            <img src="{{ $authUser->avatar }}" alt="{{ $authUser->firstName() }}" class="h-7 w-7 rounded-full border border-border object-cover">
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-ink text-[11px] font-semibold text-white">
                                {{ $authUser->initials() }}
                            </span>
                        @endif
                        <span>{{ $authUser->firstName() }}</span>
                    </a>

                    {{-- Mobile Avatar Only (no name) --}}
                    <a
                        href="{{ route('account.index') }}"
                        aria-label="My Account"
                        class="inline-flex items-center lg:hidden"
                    >
                        @if ($authUser->avatar)
                            <img src="{{ $authUser->avatar }}" alt="Account" class="h-6 w-6 rounded-full border border-border object-cover">
                        @else
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-ink text-[10px] font-semibold text-white">
                                {{ $authUser->initials() }}
                            </span>
                        @endif
                    </a>
                @else
                    <button
                        type="button"
                        data-open-auth-modal
                        aria-label="Sign in or Guest options"
                        class="hidden items-center gap-1.5 text-xs font-medium text-ink transition-colors hover:text-accent-red lg:inline-flex cursor-pointer"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>{{ session('cfh_guest_mode') ? 'Guest' : 'Sign In' }}</span>
                    </button>

                    {{-- Mobile Guest Icon Only --}}
                    <button
                        type="button"
                        data-open-auth-modal
                        aria-label="Sign in"
                        class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-border text-ink lg:hidden cursor-pointer"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </button>
                @endif

                <a href="{{ route('wishlist.index') }}" aria-label="Wishlist" class="relative inline-flex hover:text-accent-red">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    <span data-wishlist-count class="absolute -top-1.5 -right-2 flex h-4 min-w-[16px] items-center justify-center bg-accent-red px-1 text-[11px] font-semibold text-white">{{ $wishlistCount ?? 0 }}</span>
                </a>

                <a href="{{ route('cart.index') }}" aria-label="Shopping Cart" class="relative inline-flex items-center hover:text-accent-red">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span data-cart-count class="absolute -top-1.5 -right-2 flex h-4 min-w-[16px] items-center justify-center bg-accent-red px-1 text-[11px] font-semibold text-white">{{ $cartCount ?? 0 }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- 4. Navigation strip (desktop) --}}
    <div class="hidden border-b border-border bg-canvas lg:block">
        <div class="mx-auto flex max-w-7xl items-center gap-8 px-4 sm:px-6 lg:px-8">
            <button
                type="button"
                data-category-toggle
                class="flex w-60 shrink-0 items-center justify-between border-r border-border py-3 pr-4 text-xs font-semibold text-ink cursor-pointer"
            >
                <span class="flex items-center gap-2.5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    {{ $ui['all_categories'] ?? 'All Categories' }}
                    <span class="bg-accent-red px-1.5 py-0.5 text-[13px] font-bold text-white">{{ $sidebar['total_badge'] }}</span>
                </span>
                <svg class="h-3.5 w-3.5 text-ink-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
            </button>

            <nav aria-label="Main navigation" class="hidden items-center gap-7 py-3 lg:flex">
                @foreach ($nav as $item)
                    <a
                        href="{{ $item['url'] }}"
                        class="inline-flex items-center gap-1 text-[14px] font-medium tracking-wider text-ink transition-colors hover:text-accent-red"
                    >
                        {{ $item['label'] }}
                        @if ($item['has_dropdown'])
                            <svg class="h-3 w-3 text-ink-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- 4b. Mobile Horizontal Nav Strip (slow auto-scroll + swipe/drag left or right) --}}
    <nav
        aria-label="Mobile navigation"
        data-mobile-nav
        class="flex items-center overflow-x-auto border-b border-border bg-canvas py-2.5 text-xs font-semibold tracking-wider text-ink whitespace-nowrap cursor-grab active:cursor-grabbing [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:hidden"
    >
        @for ($loopSet = 0; $loopSet < 4; $loopSet++)
            <div class="flex shrink-0 items-center gap-6 px-3" @if ($loopSet > 0) aria-hidden="true" @endif>
                @foreach ($nav as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @if ($loopSet > 0) tabindex="-1" @endif
                        class="shrink-0 transition-colors hover:text-accent-red"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        @endfor
    </nav>
</header>
