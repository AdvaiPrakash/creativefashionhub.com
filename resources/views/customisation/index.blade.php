@php($isMl = app()->getLocale() === 'ml')
@php($custom = $content['CUSTOMISATION'])

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        {{-- Header --}}
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-[13px] font-semibold tracking-[0.18em] text-ink-muted uppercase">
                    <a href="{{ route('landing.index') }}" class="hover:text-ink">{{ $isMl ? 'ഹോം' : 'Home' }}</a>
                    <span class="mx-1.5">/</span>
                    <span class="text-ink">{{ $custom['title'] }}</span>
                </p>
                <span class="mt-3 block text-[13px] font-semibold tracking-[0.18em] text-accent-red uppercase">{{ $custom['eyebrow'] }}</span>
                <h1 class="mt-1 font-display text-2xl font-medium text-ink sm:text-3xl">{{ $custom['title'] }}</h1>
            </div>
            <p class="max-w-lg text-xs leading-relaxed text-ink-muted sm:text-right">{{ $custom['subtitle'] }}</p>
        </div>

        @if ($errors->any())
            <div class="mt-6 border border-accent-red bg-coupon-bg p-4 text-xs text-accent-red">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Step 1: Selectable Product Grid --}}
        <div class="mt-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display text-lg font-medium text-ink">
                    {{ $isMl ? '1. കസ്റ്റമൈസ് ചെയ്യാനുള്ള ഉൽപ്പന്നം തിരഞ്ഞെടുക്കൂ' : '1. Choose a Product to Customise' }}
                </h2>
                <div class="flex flex-wrap gap-1.5 text-xs">
                    @foreach (['all' => ($isMl ? 'എല്ലാം' : 'All'), 'men' => ($isMl ? 'പുരുഷന്മാർ' : 'Men'), 'women' => ($isMl ? 'സ്ത്രീകൾ' : 'Women'), 'unisex' => ($isMl ? 'യൂണിസെക്സ്' : 'Unisex')] as $gKey => $gLabel)
                        <button
                            type="button"
                            data-custom-gender-filter="{{ $gKey }}"
                            class="border px-3 py-1 font-medium transition cursor-pointer {{ $gKey === 'all' ? 'border-ink bg-ink text-white' : 'border-border bg-canvas text-ink hover:border-ink' }}"
                        >
                            {{ $gLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                @foreach ($products as $prod)
                    @php($isSelected = $selectedProduct && $selectedProduct->id === $prod->id)
                    @php($prodSizes = $prod->sizes ?? ['XS', 'S', 'M', 'L', 'XL', 'XXL'])
                    <button
                        type="button"
                        data-custom-pick-product
                        data-id="{{ $prod->id }}"
                        data-slug="{{ $prod->slug }}"
                        data-title="{{ $prod->localizedName() }}"
                        data-price="{{ $prod->formattedPrice() }}"
                        data-numeric-price="{{ $prod->price }}"
                        data-fee="{{ $prod->customization_fee }}"
                        data-image="{{ $prod->image }}"
                        data-gender="{{ $prod->gender }}"
                        data-garment="{{ $prod->garment_type }}"
                        data-sizes="{{ json_encode($prodSizes) }}"
                        data-description="{{ $prod->localizedDescription() }}"
                        class="group flex flex-col border text-left transition cursor-pointer {{ $isSelected ? 'border-ink ring-1 ring-ink bg-surface/50' : 'border-border bg-canvas hover:border-ink' }}"
                    >
                        <div class="relative aspect-[3/4] w-full overflow-hidden bg-surface">
                            <img src="{{ $prod->image }}" alt="{{ $prod->localizedName() }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @if ($isSelected)
                                <span data-selected-badge class="absolute top-2 left-2 bg-ink px-1.5 py-0.5 text-[10px] font-bold text-white uppercase">
                                    {{ $isMl ? 'തിരഞ്ഞെടുത്തു' : 'Selected' }}
                                </span>
                            @endif
                        </div>
                        <div class="p-2.5">
                            <p class="line-clamp-1 text-xs font-medium text-ink">{{ $prod->localizedName() }}</p>
                            <p class="mt-0.5 text-[14px] font-semibold text-ink-muted">{{ $prod->formattedPrice() }}</p>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Step 2: Customisation Studio (Preview + Measurements Form) --}}
        @if ($selectedProduct)
            <form
                id="customisation-studio"
                action="{{ route('cart.add') }}"
                method="POST"
                enctype="multipart/form-data"
                data-custom-page-form
                class="mt-10 grid grid-cols-1 gap-8 border border-border bg-canvas p-5 sm:p-8 lg:grid-cols-[360px_1fr]"
            >
                @csrf
                <input type="hidden" name="action" value="cart">
                <input type="hidden" name="is_customized" value="1">
                <input type="hidden" name="product_id" id="cp-product-id" value="{{ $selectedProduct->id }}">
                <input type="hidden" name="gender" id="cp-gender" value="{{ $selectedProduct->gender }}">
                <input type="hidden" name="garment_type" id="cp-garment" value="{{ $selectedProduct->garment_type }}">

                {{-- Left: Selected Product Preview & Price Summary --}}
                <div class="flex flex-col border border-border bg-surface/40">
                    <div class="relative aspect-[3/4] w-full overflow-hidden bg-surface">
                        <img id="cp-preview-img" src="{{ $selectedProduct->image }}" alt="{{ $selectedProduct->localizedName() }}" class="h-full w-full object-cover">
                        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 bg-ink px-2.5 py-1 text-[13px] font-semibold tracking-wider text-white uppercase">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>
                            {{ $content['UI']['customisable'] ?? 'Customisable' }}
                        </span>
                    </div>
                    <div class="space-y-2 p-4">
                        <h3 id="cp-preview-title" class="font-display text-lg font-medium text-ink">{{ $selectedProduct->localizedName() }}</h3>
                        <p id="cp-preview-desc" class="text-xs leading-relaxed text-ink-muted">{{ $selectedProduct->localizedDescription() }}</p>
                        <div class="border-t border-border pt-3 text-xs space-y-1">
                            <div class="flex justify-between">
                                <span class="text-ink-muted">{{ $isMl ? 'ഉൽപ്പന്ന വില:' : 'Base Price:' }}</span>
                                <span id="cp-base-price" class="font-semibold text-ink">{{ $selectedProduct->formattedPrice() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ink-muted">{{ $isMl ? 'കസ്റ്റമൈസേഷൻ ഫീസ്:' : 'Customisation Fee:' }}</span>
                                <span id="cp-fee-price" class="font-semibold text-ink">Rs. {{ number_format((float) $selectedProduct->customization_fee, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Size, Dynamic Body Measurements, Options & Notes --}}
                <div class="space-y-6">
                    {{-- Size Selection + Size Guide --}}
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold tracking-wider text-ink uppercase">
                                {{ $isMl ? '2. സൈസ് തിരഞ്ഞെടുക്കൂ *' : '2. Select Size *' }}
                            </span>
                            <button type="button" data-open-size-guide class="text-xs font-semibold text-accent-red underline hover:text-ink cursor-pointer">
                                {{ $isMl ? 'സൈസ് ഗൈഡ് കാണൂ' : 'Size Guide' }}
                            </button>
                        </div>
                        <div id="cp-size-list" class="mt-2.5 flex flex-wrap gap-2">
                            @foreach (array_merge($selectedProduct->sizes ?? ['XS', 'S', 'M', 'L', 'XL', 'XXL'], ['Custom Fit']) as $idx => $sz)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $sz }}" class="peer sr-only" @checked($idx === 1 || ($idx === 0 && count($selectedProduct->sizes ?? []) === 0)) required>
                                    <span class="inline-block border border-border px-3.5 py-2 text-xs font-semibold text-ink peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white">
                                        {{ $sz }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Gender-Based & Garment-Type Body Measurements --}}
                    <div class="border-t border-border pt-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">
                                    {{ $isMl ? '3. ശരീര അളവുകൾ നൽകൂ *' : '3. Body Measurements *' }}
                                </h3>
                                <p id="cp-measurement-hint" class="mt-1 text-xs text-ink-muted">
                                    {{ $isMl ? 'തിരഞ്ഞെടുത്ത വസ്ത്രത്തിനനുസരിച്ചുള്ള അളവുകൾ നൽകുക.' : 'Measurement fields adjust automatically based on garment category & gender.' }}
                                </p>
                            </div>

                            {{-- Unit Toggle (Inches / Centimeters) --}}
                            <div class="inline-flex border border-border text-xs">
                                <label class="cursor-pointer">
                                    <input type="radio" name="measurement_unit" value="in" class="peer sr-only" checked>
                                    <span class="block px-3 py-1.5 font-semibold text-ink-muted peer-checked:bg-ink peer-checked:text-white">
                                        {{ $isMl ? 'ഇഞ്ച് (in)' : 'Inches (in)' }}
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="measurement_unit" value="cm" class="peer sr-only">
                                    <span class="block px-3 py-1.5 font-semibold text-ink-muted peer-checked:bg-ink peer-checked:text-white">
                                        {{ $isMl ? 'സെ.മീ (cm)' : 'cm' }}
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- Dynamic Measurement Grid populated by JS based on gender + garment_type --}}
                        <div id="cp-measurements-grid" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            {{-- Populated cleanly by JS on init & product switch --}}
                        </div>
                    </div>

                    {{-- Customisation Options --}}
                    <div class="grid grid-cols-1 gap-4 border-t border-border pt-5 sm:grid-cols-3">
                        <div>
                            <label for="cp-fit" class="block text-xs font-semibold tracking-wider text-ink uppercase">
                                {{ $isMl ? 'ഫിറ്റിംഗ്' : 'Fit Preference' }}
                            </label>
                            <select id="cp-fit" name="fit_preference" class="mt-2 w-full border border-border bg-canvas px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                @foreach (['Regular Fit', 'Slim Fit', 'Relaxed Fit', 'Tailored Fit'] as $fit)
                                    <option value="{{ $fit }}">{{ $fit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="cp-type" class="block text-xs font-semibold tracking-wider text-ink uppercase">
                                {{ $isMl ? 'കസ്റ്റമൈസേഷൻ രീതി' : 'Customisation Type' }}
                            </label>
                            <select id="cp-type" name="customisation_type" class="mt-2 w-full border border-border bg-canvas px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                @foreach ($custom['types'] as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="cp-placement" class="block text-xs font-semibold tracking-wider text-ink uppercase">
                                {{ $isMl ? 'സ്ഥാനം' : 'Placement' }}
                            </label>
                            <select id="cp-placement" name="placement" class="mt-2 w-full border border-border bg-canvas px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                @foreach ($custom['placements'] as $placement)
                                    <option value="{{ $placement }}">{{ $placement }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Monogram, Instructions & Reference Image --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="cp-text" class="block text-xs font-semibold tracking-wider text-ink uppercase">
                                {{ $content['UI']['custom_step_text'] ?? 'Monogram / Brand Text' }}
                            </label>
                            <input
                                id="cp-text"
                                name="monogram_text"
                                type="text"
                                maxlength="40"
                                placeholder="{{ $content['UI']['custom_text_placeholder'] ?? 'e.g. Initials, Name, or Company' }}"
                                class="mt-2 w-full border border-border bg-canvas px-3.5 py-2.5 text-xs text-ink focus:border-ink focus:outline-none"
                            >
                        </div>
                        <div>
                            <label for="cp-ref-image" class="block text-xs font-semibold tracking-wider text-ink uppercase">
                                {{ $isMl ? 'റഫറൻസ് ചിത്രം (ഓപ്ഷണൽ, പരമാവധി 2MB)' : 'Reference Image (Optional, max 2MB)' }}
                            </label>
                            <input
                                id="cp-ref-image"
                                name="reference_image"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="mt-2 w-full border border-border bg-canvas px-3 py-2 text-xs text-ink file:mr-3 file:border-0 file:bg-surface file:px-3 file:py-1 file:text-xs file:font-semibold file:text-ink"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="cp-notes" class="block text-xs font-semibold tracking-wider text-ink uppercase">
                            {{ $content['UI']['custom_step_notes'] ?? 'Tailoring Instructions' }}
                        </label>
                        <textarea
                            id="cp-notes"
                            name="notes"
                            rows="2"
                            placeholder="{{ $content['UI']['custom_notes_placeholder'] ?? 'e.g. Slim sleeve, +1 in length, gold thread' }}"
                            class="mt-2 w-full border border-border bg-canvas px-3.5 py-2.5 text-xs text-ink focus:border-ink focus:outline-none"
                        ></textarea>
                    </div>

                    <div class="flex flex-col items-stretch justify-between gap-3 border-t border-border pt-5 sm:flex-row sm:items-center">
                        <p class="text-xs text-ink-muted">{{ $content['UI']['custom_dispatch_note'] ?? 'Customised orders dispatch within 3–5 business days.' }}</p>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 border border-ink bg-ink px-6 py-3 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink cursor-pointer"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>
                            <span>{{ $content['UI']['custom_submit'] ?? 'Add Customised Item to Cart' }}</span>
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </section>

    {{-- Size Guide Modal --}}
    <div data-size-guide-modal class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
        <div data-close-size-guide class="absolute inset-0 bg-black/50"></div>
        <div class="relative mx-auto mt-16 max-w-lg bg-canvas p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-border pb-3">
                <h3 class="font-display text-lg font-medium text-ink">{{ $isMl ? 'സൈസ് ഗൈഡ് (ഇഞ്ച്)' : 'Size Guide (Inches)' }}</h3>
                <button type="button" data-close-size-guide aria-label="Close" class="p-1 text-ink cursor-pointer">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="mt-4 overflow-x-auto text-xs">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-border bg-surface">
                            <th class="p-2 font-semibold">Size</th>
                            <th class="p-2 font-semibold">Chest / Bust</th>
                            <th class="p-2 font-semibold">Waist</th>
                            <th class="p-2 font-semibold">Hip</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr><td class="p-2 font-semibold">XS</td><td class="p-2">32–34</td><td class="p-2">26–28</td><td class="p-2">34–36</td></tr>
                        <tr><td class="p-2 font-semibold">S</td><td class="p-2">35–37</td><td class="p-2">29–31</td><td class="p-2">37–39</td></tr>
                        <tr><td class="p-2 font-semibold">M</td><td class="p-2">38–40</td><td class="p-2">32–34</td><td class="p-2">40–42</td></tr>
                        <tr><td class="p-2 font-semibold">L</td><td class="p-2">41–43</td><td class="p-2">35–37</td><td class="p-2">43–45</td></tr>
                        <tr><td class="p-2 font-semibold">XL</td><td class="p-2">44–46</td><td class="p-2">38–40</td><td class="p-2">46–48</td></tr>
                        <tr><td class="p-2 font-semibold">XXL</td><td class="p-2">47–50</td><td class="p-2">41–44</td><td class="p-2">49–52</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-site-shell>
