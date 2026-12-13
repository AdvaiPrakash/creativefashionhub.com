@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border pb-5">
            <div>
                <p class="text-[12px] font-semibold tracking-[0.18em] text-ink-muted uppercase">
                    <a href="{{ route('account.index', ['tab' => 'orders']) }}" class="hover:text-accent-red">← Back to Order History</a>
                </p>
                <h1 class="mt-2 font-display text-2xl font-medium text-ink">Order #{{ $order->order_number }}</h1>
                <p class="mt-0.5 text-xs text-ink-muted">
                    Placed on {{ $order->created_at->format('M d, Y h:i A') }} · Status:
                    <strong class="uppercase text-accent-green">{{ $order->status }}</strong>
                </p>
            </div>
            <span class="font-display text-xl font-semibold text-ink">Rs. {{ number_format((float) $order->total, 2) }}</span>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="md:col-span-2 divide-y divide-border border border-border bg-canvas">
                @foreach ($order->items as $item)
                    <div class="flex items-start gap-4 p-4">
                        @if ($item->product_image)
                            <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="h-20 w-16 shrink-0 bg-surface object-cover">
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-display text-sm font-medium text-ink">{{ $item->product_name }}</p>
                            <p class="mt-0.5 text-xs text-ink-muted">Size: {{ $item->size }} · Qty: {{ $item->quantity }}</p>
                            @if ($item->is_customized)
                                <span class="mt-1 inline-block bg-ink px-2 py-0.5 text-[10px] font-bold text-white uppercase">Customised</span>
                            @endif
                        </div>
                        <span class="text-xs font-semibold text-ink">Rs. {{ number_format((float) $item->line_total, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="h-fit border border-border bg-surface/50 p-5 text-xs space-y-3">
                <h2 class="font-display text-base font-medium text-ink">Delivery & Summary</h2>
                <div class="space-y-1 text-ink-muted">
                    <p class="font-semibold text-ink">{{ $order->customer_name }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->city }} — {{ $order->postal_code }}</p>
                    <p>{{ $order->customer_phone }}</p>
                </div>
                <div class="border-t border-border pt-3 space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-ink-muted">Subtotal</span>
                        <span class="font-semibold text-ink">Rs. {{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ink-muted">Shipping</span>
                        <span class="font-semibold text-ink">{{ (float) $order->shipping_fee === 0.0 ? 'Free' : 'Rs. ' . number_format((float) $order->shipping_fee, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-border pt-2 text-sm font-semibold text-ink">
                        <span>Total</span>
                        <span>Rs. {{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-site-shell>
