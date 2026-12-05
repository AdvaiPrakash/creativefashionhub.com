@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="border border-border bg-canvas p-6 sm:p-10">
            <span class="inline-block bg-accent-green px-2.5 py-1 text-[13px] font-bold tracking-wider text-white uppercase">
                {{ $isMl ? 'ഓർഡർ വിജയകരം' : 'Order Confirmed' }}
            </span>
            <h1 class="mt-3 font-display text-2xl font-medium text-ink sm:text-3xl">
                {{ $isMl ? 'നന്ദി! നിങ്ങളുടെ ഓർഡർ ലഭിച്ചു.' : 'Thank you! Your order has been placed.' }}
            </h1>
            <p class="mt-2 text-xs text-ink-muted">
                {{ $isMl ? 'ഓർഡർ നമ്പർ:' : 'Order Number:' }}
                <strong class="text-ink">{{ $order->order_number }}</strong>
            </p>

            <div class="mt-6 divide-y divide-border border-y border-border text-xs">
                @foreach ($order->items as $item)
                    <div class="py-4 space-y-1">
                        <div class="flex justify-between font-medium text-ink">
                            <span>{{ $item->product_name }} ({{ $item->size }}) × {{ $item->quantity }}</span>
                            <span>Rs. {{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                        @if ($item->is_customized && !empty($item->customization_details))
                            @php($c = $item->customization_details)
                            <div class="mt-2 bg-surface p-3 text-ink-muted space-y-1">
                                <p class="font-semibold text-ink">{{ $c['customisation_type'] ?? 'Customised' }} — {{ $c['fit_preference'] ?? '' }}</p>
                                @if (!empty($c['measurements']))
                                    <p>
                                        {{ $isMl ? 'അളവുകൾ' : 'Measurements' }} ({{ $c['unit'] ?? 'in' }}):
                                        @foreach ($c['measurements'] as $k => $v)
                                            <span class="mr-2">{{ ucwords(str_replace('_', ' ', $k)) }}: <strong>{{ $v }}</strong></span>
                                        @endforeach
                                    </p>
                                @endif
                                @if (!empty($c['monogram_text']))
                                    <p>{{ $isMl ? 'ടെക്സ്റ്റ്:' : 'Text:' }} <strong>{{ $c['monogram_text'] }}</strong></p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-5 flex justify-between text-sm font-semibold text-ink">
                <span>{{ $isMl ? 'ആകെ തുക' : 'Total Paid / Due' }}</span>
                <span>Rs. {{ number_format((float) $order->total, 2) }}</span>
            </div>

            <a href="{{ route('shop.index') }}" class="mt-6 inline-block border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                {{ $isMl ? 'ഷോപ്പിംഗ് തുടരൂ' : 'Continue Shopping' }}
            </a>
        </div>
    </section>
</x-site-shell>
