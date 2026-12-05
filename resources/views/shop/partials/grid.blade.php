@php($isMl = app()->getLocale() === 'ml')

@if ($products->isEmpty())
    <div class="border border-border bg-surface/50 px-6 py-16 text-center">
        <svg class="mx-auto h-10 w-10 text-ink-subtle" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/>
        </svg>
        <h3 class="mt-4 font-display text-xl font-medium text-ink">
            {{ $isMl ? 'ചേരുന്ന ഉൽപ്പന്നങ്ങളൊന്നും കണ്ടെത്തിയില്ല' : 'No matching products found' }}
        </h3>
        <p class="mt-2 text-xs text-ink-muted">
            {{ $isMl ? 'ഫിൽട്ടറുകൾ മാറ്റിയോ തിരയൽ വാക്ക് മാറ്റിയോ വീണ്ടും ശ്രമിക്കൂ.' : 'Try adjusting your filters or clearing your search query.' }}
        </p>
        <a
            href="{{ route('shop.index') }}"
            data-clear-filters
            class="mt-5 inline-block border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink"
        >
            {{ $isMl ? 'എല്ലാ ഉൽപ്പന്നങ്ങളും കാണൂ' : 'Reset Filters' }}
        </a>
    </div>
@else
    <div class="grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-3">
        @foreach ($products as $product)
            <x-product-card :product="$product->toCardArray()" :ui="$content['UI'] ?? []" />
        @endforeach
    </div>

    @if ($products->hasPages())
        <div class="mt-10 flex justify-center">
            {{ $products->links() }}
        </div>
    @endif
@endif
