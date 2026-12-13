@php($isMl = app()->getLocale() === 'ml')

<div class="space-y-6">
    {{-- Categories & Subcategories --}}
    <div>
        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
            {{ $isMl ? 'കാറ്റഗറികൾ' : 'Categories' }}
        </h3>
        @php($currentCatSlug = request('category'))
        <ul class="mt-3 space-y-1 text-xs">
            <li>
                <label class="cat-nav-link flex cursor-pointer items-center gap-2 rounded-xs px-2 py-1.5 transition-colors {{ !$currentCatSlug ? 'bg-surface font-semibold text-accent-red' : 'text-ink-muted hover:bg-surface hover:text-accent-red' }}">
                    <input type="radio" name="category" value="" class="accent-accent-red" @checked(!$currentCatSlug)>
                    <span>{{ $isMl ? 'എല്ലാ കാറ്റഗറികളും' : 'All Categories' }}</span>
                </label>
            </li>
            @foreach ($categories as $cat)
                @php($hasChildren = $cat->children->isNotEmpty())
                @php($isChildActive = $hasChildren && $cat->children->contains(fn ($c) => $c->slug === $currentCatSlug))
                @php($isParentHighlighted = $currentCatSlug === $cat->slug || $isChildActive)
                <li data-cat-item>
                    <div class="flex items-center justify-between rounded-xs transition-colors {{ $isParentHighlighted ? 'bg-surface font-semibold text-accent-red' : 'text-ink-muted hover:bg-surface hover:text-accent-red' }}">
                        <label class="cat-nav-link flex flex-1 cursor-pointer items-center gap-2 px-2 py-1.5">
                            <input type="radio" name="category" value="{{ $cat->slug }}" class="accent-accent-red" @checked($currentCatSlug === $cat->slug)>
                            <span>{{ $cat->localizedName() }}</span>
                        </label>
                        @if ($hasChildren)
                            <button
                                type="button"
                                data-cat-expand
                                aria-expanded="{{ $isChildActive ? 'true' : 'false' }}"
                                aria-label="Toggle {{ $cat->localizedName() }} subcategories"
                                class="cat-expand-btn shrink-0 px-2 py-1.5 text-ink-subtle transition-colors hover:text-accent-red cursor-pointer"
                            >
                                <svg class="h-3.5 w-3.5 transition-transform duration-200 {{ $isChildActive ? 'rotate-90 text-accent-red' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                            </button>
                        @endif
                    </div>
                    @if ($hasChildren)
                        <div data-cat-panel class="cat-accordion-panel {{ $isChildActive ? 'is-open' : '' }}">
                            <div class="cat-accordion-inner">
                                <ul class="mt-1 ml-4 space-y-0.5 border-l border-border pl-2.5 text-[13px]">
                                    @foreach ($cat->children as $child)
                                        @php($isSubActive = $currentCatSlug === $child->slug)
                                        <li>
                                            <label class="cat-nav-link flex cursor-pointer items-center gap-2 rounded-xs px-2 py-1 transition-colors {{ $isSubActive ? 'border-l-2 border-accent-red -ml-[11px] pl-[17px] bg-surface font-semibold text-accent-red' : 'text-ink-muted hover:bg-surface hover:text-accent-red' }}">
                                                <input type="radio" name="category" value="{{ $child->slug }}" class="accent-accent-red" @checked($isSubActive)>
                                                <span>{{ $child->localizedName() }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Subcategory Quick Filter --}}
    @if ($subcategories->isNotEmpty())
        <div class="border-t border-border pt-5">
            <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
                {{ $isMl ? 'സബ്‌കാറ്റഗറി' : 'Subcategory' }}
            </h3>
            <select name="subcategory" class="mt-2.5 w-full border border-border bg-canvas px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                <option value="">{{ $isMl ? 'എല്ലാം' : 'All Subcategories' }}</option>
                @foreach ($subcategories as $sub)
                    <option value="{{ $sub }}" @selected(request('subcategory') === $sub)>{{ $sub }}</option>
                @endforeach
            </select>
        </div>
    @endif

    {{-- Gender --}}
    <div class="border-t border-border pt-5">
        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
            {{ $isMl ? 'ജെൻഡർ' : 'Gender' }}
        </h3>
        <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
            @foreach (['' => ($isMl ? 'എല്ലാം' : 'All'), 'men' => ($isMl ? 'പുരുഷന്മാർ' : 'Men'), 'women' => ($isMl ? 'സ്ത്രീകൾ' : 'Women'), 'unisex' => ($isMl ? 'യൂണിസെക്സ്' : 'Unisex')] as $val => $label)
                <label class="flex cursor-pointer items-center gap-2 border border-border px-2.5 py-2 hover:border-ink">
                    <input type="radio" name="gender" value="{{ $val }}" class="accent-ink" @checked(request('gender', '') === $val)>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Size --}}
    <div class="border-t border-border pt-5">
        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
            {{ $isMl ? 'സൈസ്' : 'Size' }}
        </h3>
        <div class="mt-2.5 flex flex-wrap gap-1.5">
            <label class="cursor-pointer">
                <input type="radio" name="size" value="" class="peer sr-only" @checked(!request('size'))>
                <span class="inline-block border border-border px-2.5 py-1 text-xs font-medium text-ink-muted peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white">
                    {{ $isMl ? 'എല്ലാം' : 'All' }}
                </span>
            </label>
            @foreach ($sizes as $sz)
                <label class="cursor-pointer">
                    <input type="radio" name="size" value="{{ $sz }}" class="peer sr-only" @checked(request('size') === $sz)>
                    <span class="inline-block border border-border px-2.5 py-1 text-xs font-medium text-ink peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white">
                        {{ $sz }}
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Price Range --}}
    <div class="border-t border-border pt-5">
        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
            {{ $isMl ? 'വില (Rs.)' : 'Price Range (Rs.)' }}
        </h3>
        <div class="mt-2.5 grid grid-cols-2 gap-2">
            <input
                type="number"
                name="min_price"
                min="0"
                step="1"
                value="{{ request('min_price') }}"
                placeholder="{{ $isMl ? 'മിനിമം' : 'Min' }}"
                class="w-full border border-border bg-canvas px-2.5 py-2 text-xs text-ink focus:border-ink focus:outline-none"
            >
            <input
                type="number"
                name="max_price"
                min="0"
                step="1"
                value="{{ request('max_price') }}"
                placeholder="{{ $isMl ? 'മാക്സിമം' : 'Max' }}"
                class="w-full border border-border bg-canvas px-2.5 py-2 text-xs text-ink focus:border-ink focus:outline-none"
            >
        </div>
    </div>

    {{-- Brand --}}
    @if ($brands->isNotEmpty())
        <div class="border-t border-border pt-5">
            <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
                {{ $isMl ? 'ബ്രാൻഡ്' : 'Brand' }}
            </h3>
            <select name="brand" class="mt-2.5 w-full border border-border bg-canvas px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                <option value="">{{ $isMl ? 'എല്ലാ ബ്രാൻഡുകളും' : 'All Brands' }}</option>
                @foreach ($brands as $b)
                    <option value="{{ $b }}" @selected(request('brand') === $b)>{{ $b }}</option>
                @endforeach
            </select>
        </div>
    @endif

    {{-- Availability & Customisable --}}
    <div class="space-y-2.5 border-t border-border pt-5 text-xs">
        <label class="flex cursor-pointer items-center gap-2.5 text-ink">
            <input type="checkbox" name="in_stock" value="1" class="h-4 w-4 accent-ink" @checked(request()->boolean('in_stock'))>
            <span>{{ $isMl ? 'സ്റ്റോക്കുള്ളവ മാത്രം' : 'In Stock Only' }}</span>
        </label>
        <label class="flex cursor-pointer items-center gap-2.5 text-ink">
            <input type="checkbox" name="customizable" value="1" class="h-4 w-4 accent-ink" @checked(request()->boolean('customizable'))>
            <span>{{ $isMl ? 'കസ്റ്റമൈസ് ചെയ്യാവുന്നവ മാത്രം' : 'Customisable Only' }}</span>
        </label>
    </div>

    {{-- Clear All Filters --}}
    <div class="border-t border-border pt-4">
        <a
            href="{{ route('shop.index') }}"
            data-clear-filters
            class="block w-full border border-border bg-surface py-2 text-center text-xs font-semibold text-ink transition hover:border-ink hover:bg-ink hover:text-white"
        >
            {{ $isMl ? 'എല്ലാ ഫിൽട്ടറുകളും നീക്കുക' : 'Clear All Filters' }}
        </a>
    </div>
</div>
