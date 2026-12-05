@php($isMl = app()->getLocale() === 'ml')

<div class="space-y-6">
    {{-- Categories & Subcategories --}}
    <div>
        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
            {{ $isMl ? 'കാറ്റഗറികൾ' : 'Categories' }}
        </h3>
        <ul class="mt-3 space-y-1.5 text-xs">
            <li>
                <label class="flex cursor-pointer items-center gap-2 text-ink-muted hover:text-ink">
                    <input type="radio" name="category" value="" class="accent-ink" @checked(!request('category'))>
                    <span class="{{ !request('category') ? 'font-semibold text-ink' : '' }}">
                        {{ $isMl ? 'എല്ലാ കാറ്റഗറികളും' : 'All Categories' }}
                    </span>
                </label>
            </li>
            @foreach ($categories as $cat)
                <li>
                    <label class="flex cursor-pointer items-center gap-2 text-ink-muted hover:text-ink">
                        <input type="radio" name="category" value="{{ $cat->slug }}" class="accent-ink" @checked(request('category') === $cat->slug)>
                        <span class="{{ request('category') === $cat->slug ? 'font-semibold text-ink' : '' }}">
                            {{ $cat->localizedName() }}
                        </span>
                    </label>
                    @if ($cat->children->isNotEmpty())
                        <ul class="mt-1 ml-5 space-y-1 border-l border-border pl-2.5 text-[14px]">
                            @foreach ($cat->children as $child)
                                <li>
                                    <label class="flex cursor-pointer items-center gap-2 text-ink-muted hover:text-ink">
                                        <input type="radio" name="subcategory" value="{{ $child->name }}" class="accent-ink" @checked(request('subcategory') === $child->name)>
                                        <span>{{ $child->localizedName() }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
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
