@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <div class="border-b border-border pb-5">
            <h1 class="font-display text-2xl font-medium text-ink sm:text-3xl">
                {{ $isMl ? 'നിങ്ങളുടെ ഷോപ്പിംഗ് കാർട്ട്' : 'Shopping Cart' }}
            </h1>
        </div>

        @if (session('cart_success'))
            <div class="mt-5 border border-accent-green bg-surface px-4 py-3 text-xs font-medium text-accent-green">
                {{ session('cart_success') }}
            </div>
        @endif
        @if (session('cart_error'))
            <div class="mt-5 border border-accent-red bg-coupon-bg px-4 py-3 text-xs font-medium text-accent-red">
                {{ session('cart_error') }}
            </div>
        @endif

        @if (empty($cart))
            <div class="mt-8 border border-border bg-surface/50 px-6 py-16 text-center">
                <p class="font-display text-lg text-ink">{{ $isMl ? 'നിങ്ങളുടെ കാർട്ട് ഇപ്പോൾ ശൂന്യമാണ്.' : 'Your cart is currently empty.' }}</p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('shop.index') }}" class="border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                        {{ $isMl ? 'ഷോപ്പിലേക്ക് പോകൂ' : 'Browse Shop' }}
                    </a>
                    <a href="{{ route('customisation.index') }}" class="border border-border bg-canvas px-6 py-2.5 text-xs font-semibold text-ink transition hover:border-ink">
                        {{ $isMl ? 'കസ്റ്റമൈസേഷൻ തുടങ്ങൂ' : 'Start Customising' }}
                    </a>
                </div>
            </div>
        @else
            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[1fr_340px]">
                {{-- Cart Items --}}
                <div class="divide-y divide-border border border-border bg-canvas">
                    @foreach ($cart as $item)
                        @php($unitTotal = $item['unit_price'] + ($item['customization_fee'] ?? 0))
                        <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-start sm:p-5">
                            <a href="{{ route('shop.show', $item['slug']) }}" class="h-28 w-22 shrink-0 overflow-hidden bg-surface">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover">
                            </a>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <a href="{{ route('shop.show', $item['slug']) }}" class="font-display text-base font-medium text-ink hover:text-accent-red">
                                            {{ $item['name'] }}
                                        </a>
                                        <p class="mt-0.5 text-xs text-ink-muted">
                                            {{ $isMl ? 'സൈസ്:' : 'Size:' }} <strong class="text-ink">{{ $item['size'] }}</strong>
                                        </p>
                                    </div>
                                    <span class="text-sm font-semibold text-ink">
                                        Rs. {{ number_format($unitTotal * $item['quantity'], 2) }}
                                    </span>
                                </div>

                                @if (!empty($item['is_customized']) && !empty($item['customization']))
                                    @php($c = $item['customization'])
                                    <div class="mt-3 border border-border bg-surface/60 p-3 text-xs space-y-1">
                                        <span class="inline-block bg-ink px-2 py-0.5 text-[10px] font-bold tracking-wider text-white uppercase">
                                            {{ $isMl ? 'കസ്റ്റമൈസ് ചെയ്തത്' : 'Customised' }}
                                            @if (($item['customization_fee'] ?? 0) > 0)
                                                (+Rs. {{ number_format($item['customization_fee'], 2) }})
                                            @endif
                                        </span>
                                        <p class="text-ink-muted">
                                            <strong class="text-ink">{{ $c['customisation_type'] ?? '' }}</strong>
                                            @if (!empty($c['fit_preference'])) · {{ $c['fit_preference'] }} @endif
                                            @if (!empty($c['placement'])) · {{ $c['placement'] }} @endif
                                        </p>
                                        @if (!empty($c['measurements']))
                                            <p class="text-ink-muted">
                                                {{ $isMl ? 'അളവുകൾ' : 'Measurements' }} ({{ $c['unit'] ?? 'in' }}):
                                                @foreach ($c['measurements'] as $mKey => $mVal)
                                                    <span class="mr-2 inline-block text-ink">{{ ucwords(str_replace('_', ' ', $mKey)) }}: <strong>{{ $mVal }}</strong></span>
                                                @endforeach
                                            </p>
                                        @endif
                                        @if (!empty($c['monogram_text']))
                                            <p class="text-ink-muted">{{ $isMl ? 'ടെക്സ്റ്റ്:' : 'Text:' }} <strong class="text-ink">{{ $c['monogram_text'] }}</strong></p>
                                        @endif
                                        @if (!empty($c['notes']))
                                            <p class="text-ink-muted">{{ $isMl ? 'കുറിപ്പുകൾ:' : 'Notes:' }} {{ $c['notes'] }}</p>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-3 flex flex-wrap items-center gap-4">
                                    @if (!($item['in_stock'] ?? true))
                                        <span class="bg-coupon-bg px-2.5 py-1 text-[11px] font-semibold text-accent-red">
                                            {{ $isMl ? 'സ്റ്റോക്കില്ല' : 'Out of Stock — please remove' }}
                                        </span>
                                    @else
                                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-1.5" data-cart-qty-form>
                                            @csrf
                                            <input type="hidden" name="line_key" value="{{ $item['line_key'] }}">
                                            <span class="mr-1 text-xs text-ink-muted">{{ $isMl ? 'എണ്ണം:' : 'Qty:' }}</span>
                                            <button
                                                type="submit"
                                                name="quantity"
                                                value="{{ max(1, $item['quantity'] - 1) }}"
                                                @disabled($item['quantity'] <= 1)
                                                aria-label="Decrease quantity"
                                                class="flex h-7 w-7 items-center justify-center border border-border bg-canvas text-xs font-semibold text-ink transition hover:border-ink disabled:opacity-40 cursor-pointer"
                                            >−</button>
                                            <span class="flex h-7 min-w-[32px] items-center justify-center border border-border bg-surface px-2 text-xs font-semibold text-ink">
                                                {{ $item['quantity'] }}
                                            </span>
                                            <button
                                                type="submit"
                                                name="quantity"
                                                value="{{ min(20, $item['stock'] ?? 20, $item['quantity'] + 1) }}"
                                                @disabled($item['quantity'] >= min(20, $item['stock'] ?? 20))
                                                aria-label="Increase quantity"
                                                class="flex h-7 w-7 items-center justify-center border border-border bg-canvas text-xs font-semibold text-ink transition hover:border-ink disabled:opacity-40 cursor-pointer"
                                            >+</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="line_key" value="{{ $item['line_key'] }}">
                                        <button type="submit" class="text-xs text-accent-red hover:underline cursor-pointer">
                                            {{ $isMl ? 'നീക്കം ചെയ്യൂ' : 'Remove' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="h-fit border border-border bg-surface/50 p-6">
                    <h2 class="font-display text-lg font-medium text-ink">{{ $isMl ? 'ഓർഡർ സംഗ്രഹം' : 'Order Summary' }}</h2>
                    @php($shipping = $subtotal >= 130 ? 0 : 20)
                    <div class="mt-4 space-y-2 border-b border-border pb-4 text-xs">
                        <div class="flex justify-between">
                            <span class="text-ink-muted">{{ $isMl ? 'സബ്‌ടോട്ടൽ' : 'Subtotal' }}</span>
                            <span class="font-semibold text-ink">Rs. {{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-muted">{{ $isMl ? 'ഷിപ്പിംഗ്' : 'Shipping' }}</span>
                            <span class="font-semibold text-ink">{{ $shipping === 0 ? ($isMl ? 'സൗജന്യം' : 'Free') : 'Rs. ' . number_format($shipping, 2) }}</span>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-between text-sm font-semibold text-ink">
                        <span>{{ $isMl ? 'ആകെ തുക' : 'Total' }}</span>
                        <span>Rs. {{ number_format($subtotal + $shipping, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="mt-6 block w-full bg-ink py-3 text-center text-xs font-semibold text-white transition hover:bg-ink/90">
                        {{ $isMl ? 'ചെക്കൗട്ടിലേക്ക് പോകൂ' : 'Proceed to Checkout' }}
                    </a>
                </div>
            </div>
        @endif
    </section>
</x-site-shell>
