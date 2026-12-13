@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <div class="border-b border-border pb-5">
            <h1 class="font-display text-2xl font-medium text-ink sm:text-3xl">
                {{ $isMl ? 'ചെക്കൗട്ട്' : 'Checkout' }}
            </h1>
        </div>

        @if ($errors->any())
            <div class="mt-5 border border-accent-red bg-coupon-bg p-4 text-xs text-accent-red">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[1fr_380px]">
            @csrf

            <div class="space-y-5 border border-border bg-canvas p-6">
                <h2 class="font-display text-lg font-medium text-ink">
                    {{ $isMl ? 'ഡെലിവറി വിവരങ്ങൾ' : 'Shipping Details' }}
                </h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-ink">{{ $isMl ? 'മുഴുവൻ പേര് *' : 'Full Name *' }}</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', $defaultAddress->recipient_name ?? $user->name ?? '') }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink">{{ $isMl ? 'ഇമെയിൽ *' : 'Email *' }}</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-semibold text-ink">{{ $isMl ? 'ഫോൺ നമ്പർ *' : 'Phone *' }}</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone', $defaultAddress->phone ?? $user->phone ?? '') }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink">{{ $isMl ? 'നഗരം *' : 'City *' }}</label>
                        <input type="text" name="city" value="{{ old('city', $defaultAddress->city ?? '') }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink">{{ $isMl ? 'പിൻ കോഡ് *' : 'Postal Code *' }}</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $defaultAddress->postal_code ?? '') }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink">{{ $isMl ? 'വിലാസം *' : 'Street Address *' }}</label>
                    <textarea name="shipping_address" rows="2" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">{{ old('shipping_address', $defaultAddress->address_line ?? '') }}</textarea>
                </div>

                <div class="border-t border-border pt-4">
                    <span class="block text-xs font-semibold text-ink">{{ $isMl ? 'പേയ്‌മെന്റ് രീതി *' : 'Payment Method *' }}</span>
                    <div class="mt-2.5 grid grid-cols-1 gap-2 sm:grid-cols-3 text-xs">
                        @foreach (['cod' => ($isMl ? 'ക്യാഷ് ഓൺ ഡെലിവറി' : 'Cash on Delivery'), 'upi' => 'UPI', 'card' => ($isMl ? 'ക്രെഡിറ്റ് / ഡെബിറ്റ് കാർഡ്' : 'Credit / Debit Card')] as $pmVal => $pmLabel)
                            <label class="flex cursor-pointer items-center gap-2 border border-border p-3 hover:border-ink">
                                <input type="radio" name="payment_method" value="{{ $pmVal }}" class="accent-ink" @checked(old('payment_method', 'cod') === $pmVal)>
                                <span>{{ $pmLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="h-fit border border-border bg-surface/50 p-6">
                <h2 class="font-display text-lg font-medium text-ink">{{ $isMl ? 'നിങ്ങളുടെ ഓർഡർ' : 'Your Order' }}</h2>
                <div class="mt-4 divide-y divide-border text-xs">
                    @foreach ($cart as $item)
                        @php($unitTotal = $item['unit_price'] + ($item['customization_fee'] ?? 0))
                        <div class="py-3 space-y-1">
                            <div class="flex justify-between gap-2">
                                <span class="font-medium text-ink">{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                                <span class="shrink-0 font-semibold text-ink">Rs. {{ number_format($unitTotal * $item['quantity'], 2) }}</span>
                            </div>
                            <p class="text-ink-muted">{{ $isMl ? 'സൈസ്:' : 'Size:' }} {{ $item['size'] }}</p>
                            @if (!empty($item['is_customized']) && !empty($item['customization']))
                                <p class="text-accent-red font-medium">
                                    {{ $isMl ? 'കസ്റ്റമൈസ് ചെയ്തത്:' : 'Customised:' }}
                                    {{ $item['customization']['customisation_type'] ?? '' }}
                                    ({{ $item['customization']['unit'] ?? 'in' }})
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 space-y-2 border-t border-border pt-4 text-xs">
                    <div class="flex justify-between">
                        <span class="text-ink-muted">{{ $isMl ? 'സബ്‌ടോട്ടൽ' : 'Subtotal' }}</span>
                        <span class="font-semibold">Rs. {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ink-muted">{{ $isMl ? 'ഷിപ്പിംഗ്' : 'Shipping' }}</span>
                        <span class="font-semibold">{{ $shippingFee === 0.0 ? ($isMl ? 'സൗജന്യം' : 'Free') : 'Rs. ' . number_format($shippingFee, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-border pt-3 text-sm font-semibold text-ink">
                        <span>{{ $isMl ? 'ആകെ തുക' : 'Total' }}</span>
                        <span>Rs. {{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full bg-ink py-3 text-xs font-semibold text-white transition hover:bg-ink/90 cursor-pointer">
                    {{ $isMl ? 'ഓർഡർ ഉറപ്പാക്കൂ' : 'Place Order' }}
                </button>
            </div>
        </form>
    </section>
</x-site-shell>
