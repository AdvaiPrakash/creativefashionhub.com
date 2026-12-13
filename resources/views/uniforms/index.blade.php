@php($isMl = app()->getLocale() === 'ml')
@php($uniforms = $content['UNIFORMS_SECTION'] ?? [])
@php($brandLogos = $content['BRAND_LOGOS'] ?? [])

<x-site-shell :content="$content">
    {{-- School & Uniform Brand Partners (Scrolling Marquee right below navbar) --}}
    <section class="border-b border-border bg-canvas">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <div class="mb-2 flex items-baseline justify-between">
                <h2 class="font-display text-xs font-semibold tracking-[0.16em] text-ink uppercase">
                    {{ $isMl ? 'സ്കൂൾ & യൂണിഫോം ബ്രാൻഡ് പങ്കാളികൾ' : 'School & Uniform Brand Partners' }}
                </h2>
                <span class="hidden text-[11px] text-ink-muted uppercase tracking-wider sm:inline">Hover to pause</span>
            </div>
            <div class="relative overflow-x-auto no-scrollbar lg:overflow-hidden">
                <div class="brand-marquee-track items-center">
                    @for ($loopSet = 0; $loopSet < 8; $loopSet++)
                        <div class="flex shrink-0 items-center" @if ($loopSet > 0) aria-hidden="true" @endif>
                            <a
                                href="{{ route('shop.index', ['category' => 'school-uniforms']) }}"
                                @if ($loopSet > 0) tabindex="-1" @endif
                                class="mx-6 flex items-center gap-3 border border-border bg-surface px-4 py-1.5 transition hover:border-accent-red sm:mx-10"
                            >
                                <img
                                    src="/images/brands/kendriya-vidyalaya.svg"
                                    alt="Kendriya Vidyalaya"
                                    width="36"
                                    height="36"
                                    class="h-8 w-auto shrink-0 object-contain"
                                >
                                <span class="text-xs font-semibold tracking-wide text-ink whitespace-nowrap">Kendriya Vidyalaya</span>
                            </a>
                            <a
                                href="{{ route('shop.index', ['category' => 'school-uniforms']) }}"
                                @if ($loopSet > 0) tabindex="-1" @endif
                                class="mx-6 flex items-center gap-3 border border-border bg-surface px-4 py-1.5 transition hover:border-accent-red sm:mx-10"
                            >
                                <img
                                    src="/images/brands/toc-h-public-school.png"
                                    alt="Toc H Public School"
                                    width="48"
                                    height="32"
                                    class="h-8 w-auto shrink-0 object-contain"
                                >
                                <span class="text-xs font-semibold tracking-wide text-ink whitespace-nowrap">Toc H Public School</span>
                            </a>
                            <a
                                href="{{ route('shop.index', ['category' => 'college-uniforms']) }}"
                                @if ($loopSet > 0) tabindex="-1" @endif
                                class="mx-6 flex items-center gap-3 border border-border bg-surface px-4 py-1.5 transition hover:border-accent-red sm:mx-10"
                            >
                                <img
                                    src="/images/brands/rajagiri-college.png"
                                    alt="Rajagiri College"
                                    width="36"
                                    height="32"
                                    class="h-8 w-auto shrink-0 object-contain"
                                >
                                <span class="text-xs font-semibold tracking-wide text-ink whitespace-nowrap">Rajagiri College</span>
                            </a>
                            <a
                                href="{{ route('shop.index', ['category' => 'school-uniforms']) }}"
                                @if ($loopSet > 0) tabindex="-1" @endif
                                class="mx-6 flex items-center gap-3 border border-border bg-surface px-4 py-1.5 transition hover:border-accent-red sm:mx-10"
                            >
                                <img
                                    src="/images/brands/bhavans-vidya-mandir.png"
                                    alt="Bhavan's Vidya Mandir"
                                    width="160"
                                    height="32"
                                    class="h-8 w-auto shrink-0 object-contain"
                                >
                            </a>
                            <a
                                href="{{ route('shop.index', ['category' => 'school-uniforms']) }}"
                                @if ($loopSet > 0) tabindex="-1" @endif
                                class="mx-6 flex items-center gap-3 border border-border bg-surface px-4 py-1.5 transition hover:border-accent-red sm:mx-10"
                            >
                                <img
                                    src="/images/brands/chinmaya-vidyalaya.png"
                                    alt="Chinmaya Vidyalaya"
                                    width="24"
                                    height="32"
                                    class="h-8 w-auto shrink-0 object-contain mix-blend-multiply"
                                >
                                <span class="text-xs font-semibold tracking-wide text-ink whitespace-nowrap">Chinmaya Vidyalaya</span>
                            </a>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    {{-- 1. Uniforms Hero Banner --}}
    <section class="relative overflow-hidden bg-surface-alt">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative min-h-[340px] overflow-hidden sm:min-h-[420px] lg:min-h-[480px] flex items-center">
                <x-picture
                    src="/images/hero/uniforms-hero.jpg"
                    alt="{{ $uniforms['title'] ?? 'School, Corporate & Institutional Uniforms' }}"
                    :eager="true"
                    sizes="(max-width: 640px) 480px, 1280px"
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-right"
                />
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-r from-black/65 via-black/40 to-transparent"></div>

                <div class="relative z-10 max-w-2xl py-12 px-4 sm:px-10">
                    <p class="text-[11px] font-semibold tracking-[0.2em] text-white/85 uppercase">
                        <a href="{{ route('landing.index') }}" class="hover:underline">{{ $isMl ? 'ഹോം' : 'Home' }}</a>
                        <span class="mx-1.5">/</span>
                        <span>{{ $isMl ? 'യൂണിഫോമുകൾ' : 'Uniforms' }}</span>
                    </p>
                    <span class="mt-4 inline-block text-[12px] font-semibold tracking-[0.18em] text-white/90 uppercase">
                        {{ $uniforms['eyebrow'] ?? 'CUSTOM UNIFORMS • INSTITUTIONAL & BULK ORDERS' }}
                    </span>
                    <h1 class="mt-2 font-display text-3xl leading-tight font-medium text-white sm:text-5xl">
                        {{ $uniforms['title'] ?? 'School, Corporate & Institutional Uniforms' }}
                    </h1>
                    <p class="mt-3 max-w-xl text-xs leading-relaxed text-white/90 sm:text-sm">
                        {{ $uniforms['subtitle'] ?? 'Precision-stitched uniforms crafted for daily comfort, colorfast durability, and custom crest embroidery.' }}
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="#ready-made-uniforms" class="border border-white bg-white px-5 py-2.5 text-xs font-semibold text-ink transition hover:bg-transparent hover:text-white">
                            {{ $isMl ? 'റെഡി-മെയ്ഡ് യൂണിഫോമുകൾ' : 'Shop Ready-Made' }}
                        </a>
                        <a href="#custom-uniforms" class="border border-white/80 bg-transparent px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-white hover:text-ink">
                            {{ $isMl ? 'കസ്റ്റം യൂണിഫോമുകൾ' : 'Custom Uniform Solutions' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Uniform Categories Navigation --}}
    <section class="border-b border-border bg-canvas">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-2 sm:gap-4 text-xs font-semibold">
                <a href="#school-uniforms" class="border border-border px-3.5 py-2 text-ink transition hover:border-accent-red hover:text-accent-red">
                    {{ $isMl ? 'സ്കൂൾ യൂണിഫോമുകൾ' : 'School Uniforms' }}
                </a>
                <a href="#corporate-uniforms" class="border border-border px-3.5 py-2 text-ink transition hover:border-accent-red hover:text-accent-red">
                    {{ $isMl ? 'കോർപ്പറേറ്റ് യൂണിഫോമുകൾ' : 'Corporate Uniforms' }}
                </a>
                <a href="#institutional-uniforms" class="border border-border px-3.5 py-2 text-ink transition hover:border-accent-red hover:text-accent-red">
                    {{ $isMl ? 'ഇൻസ്റ്റിറ്റ്യൂഷണൽ യൂണിഫോമുകൾ' : 'Institutional Uniforms' }}
                </a>
                <a href="#ready-made-uniforms" class="border border-border px-3.5 py-2 text-ink transition hover:border-accent-red hover:text-accent-red">
                    {{ $isMl ? 'റെഡി-മെയ്ഡ്' : 'Ready-Made' }}
                </a>
                <a href="#custom-uniforms" class="border border-accent-red bg-accent-red px-3.5 py-2 text-white transition hover:bg-ink hover:border-ink">
                    {{ $isMl ? 'കസ്റ്റം ഓർഡറുകൾ' : 'Custom Orders' }}
                </a>
            </div>
            <span class="text-xs text-ink-muted">
                <strong class="text-ink">{{ $readyMadeUniforms->count() }}</strong> {{ $isMl ? 'റെഡി-മെയ്ഡ് ശേഖരങ്ങൾ' : 'ready-made collections' }}
            </span>
        </div>
    </section>

    {{-- 3. School Uniforms Showcase --}}
    <section id="school-uniforms" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-8 border border-border bg-canvas lg:grid-cols-2">
            <div class="relative aspect-[4/3] overflow-hidden bg-surface lg:aspect-auto lg:h-[420px]">
                <x-picture
                    src="/images/hero/uniform-hero.jpg"
                    alt="School Uniforms Showcase"
                    sizes="(max-width: 640px) 480px, 640px"
                    class="h-full w-full object-cover object-top"
                />
                <span class="absolute top-3 left-3 bg-accent-red px-2.5 py-1 text-[10px] font-bold tracking-wider text-white uppercase">
                    {{ $isMl ? 'സ്കൂൾ യൂണിഫോമുകൾ' : 'School Uniforms' }}
                </span>
            </div>
            <div class="p-6 sm:p-10 lg:p-12">
                <span class="text-[12px] font-semibold tracking-[0.18em] text-accent-red uppercase">
                    {{ $isMl ? 'സ്കൂൾ & ക്യാമ്പസ് കളക്ഷൻ' : 'SCHOOL & CAMPUS COLLECTION' }}
                </span>
                <h2 class="mt-2 font-display text-2xl font-medium text-ink sm:text-3xl">
                    {{ $uniforms['items'][0]['title'] ?? 'School & Campus Uniforms' }}
                </h2>
                <p class="mt-3 text-xs leading-relaxed text-ink-muted sm:text-sm">
                    {{ $uniforms['items'][0]['subtitle'] ?? 'Checked shirts, pinafores, trousers, and house-crest blazers built for everyday school wear.' }}
                </p>
                <ul class="mt-4 space-y-1.5 text-xs text-ink">
                    <li>• Breathable, colorfast cotton-rich blends for all-day comfort</li>
                    <li>• Full size runs from primary through senior secondary</li>
                    <li>• Custom school crest embroidery and house-color trims</li>
                </ul>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index', ['category' => 'school-uniforms']) }}" class="border border-ink bg-ink px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                        {{ $isMl ? 'സ്കൂൾ യൂണിഫോമുകൾ കാണൂ' : 'Shop School Uniforms' }}
                    </a>
                    <a href="{{ route('customisation.index') }}" class="border border-border bg-canvas px-5 py-2.5 text-xs font-semibold text-ink transition hover:border-ink">
                        {{ $isMl ? 'സ്കൂൾ കസ്റ്റമൈസേഷൻ' : 'Customise for Your School' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Corporate & 6. Institutional Uniforms Sections --}}
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8 space-y-10">
        {{-- Corporate Uniforms --}}
        <div id="corporate-uniforms" class="grid grid-cols-1 items-center gap-8 border border-border bg-surface/40 lg:grid-cols-2">
            <div class="order-2 p-6 sm:p-10 lg:order-1 lg:p-12">
                <span class="text-[12px] font-semibold tracking-[0.18em] text-accent-red uppercase">
                    {{ $isMl ? 'കോർപ്പറേറ്റ് & ഓഫീസ്' : 'CORPORATE & EXECUTIVE' }}
                </span>
                <h2 class="mt-2 font-display text-2xl font-medium text-ink sm:text-3xl">
                    {{ $uniforms['items'][1]['title'] ?? 'Corporate & Office Tailoring' }}
                </h2>
                <p class="mt-3 text-xs leading-relaxed text-ink-muted sm:text-sm">
                    {{ $uniforms['items'][1]['subtitle'] ?? 'Tailored navy blazers, wrinkle-resistant dress shirts, and trousers with brand embroidery.' }}
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index', ['category' => 'corporate-uniforms']) }}" class="border border-ink bg-ink px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                        {{ $isMl ? 'കോർപ്പറേറ്റ് യൂണിഫോമുകൾ' : 'Shop Corporate Uniforms' }}
                    </a>
                    <a href="{{ route('customisation.index') }}" class="border border-border bg-canvas px-5 py-2.5 text-xs font-semibold text-ink transition hover:border-ink">
                        {{ $isMl ? 'ലോഗോ എംബ്രോയ്ഡറി' : 'Request Logo Embroidery' }}
                    </a>
                </div>
            </div>
            <div class="relative order-1 aspect-[4/3] overflow-hidden bg-surface lg:order-2 lg:aspect-auto lg:h-[400px]">
                <x-picture
                    src="/images/categories/uniforms.jpg"
                    alt="Corporate Uniforms"
                    sizes="(max-width: 640px) 480px, 640px"
                    class="h-full w-full object-cover object-top"
                />
            </div>
        </div>

        {{-- Institutional Uniforms --}}
        <div id="institutional-uniforms" class="grid grid-cols-1 items-center gap-8 border border-border bg-canvas lg:grid-cols-2">
            <div class="relative aspect-[4/3] overflow-hidden bg-surface lg:aspect-auto lg:h-[400px]">
                <x-picture
                    src="/images/products/product-4.jpg"
                    alt="Institutional, College & Service Uniforms"
                    sizes="(max-width: 640px) 480px, 640px"
                    class="h-full w-full object-cover"
                />
            </div>
            <div class="p-6 sm:p-10 lg:p-12">
                <span class="text-[12px] font-semibold tracking-[0.18em] text-accent-red uppercase">
                    {{ $isMl ? 'കോളേജ്, ഹോസ്പിറ്റാലിറ്റി & വർക്ക്‌വെയർ' : 'COLLEGE, HOSPITALITY & WORKWEAR' }}
                </span>
                <h2 class="mt-2 font-display text-2xl font-medium text-ink sm:text-3xl">
                    {{ $isMl ? 'ഇൻസ്റ്റിറ്റ്യൂഷണൽ & സർവീസ് യൂണിഫോമുകൾ' : 'Institutional, College & Service Uniforms' }}
                </h2>
                <p class="mt-3 text-xs leading-relaxed text-ink-muted sm:text-sm">
                    {{ $uniforms['items'][2]['subtitle'] ?? 'Breathable scrubs, chef coats, college blazers, and durable team workwear built for demanding shifts.' }}
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index', ['category' => 'college-uniforms']) }}" class="border border-ink bg-ink px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                        {{ $isMl ? 'കോളേജ് & ഇൻസ്റ്റിറ്റ്യൂഷണൽ' : 'Explore Institutional' }}
                    </a>
                    <a href="{{ route('shop.index', ['category' => 'uniforms']) }}" class="border border-border bg-canvas px-5 py-2.5 text-xs font-semibold text-ink transition hover:border-ink">
                        {{ $isMl ? 'എല്ലാ യൂണിഫോമുകളും' : 'View All Uniforms' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Ready-Made Uniforms (Database Products) --}}
    <section id="ready-made-uniforms" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-3 border-b border-border pb-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-[12px] font-semibold tracking-[0.18em] text-accent-red uppercase">
                    {{ $isMl ? 'ഇപ്പോൾ വാങ്ങാൻ ലഭ്യം' : 'READY TO SHIP' }}
                </span>
                <h2 class="mt-1 font-display text-2xl font-medium text-ink sm:text-3xl">
                    {{ $isMl ? 'റെഡി-മെയ്ഡ് യൂണിഫോമുകൾ' : 'Ready-Made Uniforms' }}
                </h2>
            </div>
            <a href="{{ route('shop.index', ['category' => 'uniforms']) }}" class="text-xs font-semibold text-ink hover:text-accent-red">
                {{ $isMl ? 'ഷോപ്പിൽ എല്ലാം കാണൂ →' : 'View all in Shop →' }}
            </a>
        </div>

        @if ($readyMadeUniforms->isEmpty())
            <p class="mt-6 text-xs text-ink-muted">No uniform products found yet. Check back soon.</p>
        @else
            <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4">
                @foreach ($readyMadeUniforms as $product)
                    <x-reveal :delay="$loop->index * 60">
                        <x-product-card :product="$product->toCardArray()" :ui="$content['UI'] ?? []" />
                    </x-reveal>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 8. Custom Uniform Solutions --}}
    <section id="custom-uniforms" class="border-y border-border bg-surface/60 py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[1fr_1.2fr] lg:items-center">
                <div>
                    <span class="text-[12px] font-semibold tracking-[0.18em] text-accent-red uppercase">
                        {{ $content['CUSTOMISATION']['eyebrow'] ?? 'BESPOKE TAILORING & PERSONALISATION' }}
                    </span>
                    <h2 class="mt-1.5 font-display text-2xl font-medium text-ink sm:text-3xl">
                        {{ $isMl ? 'സ്കൂൾ, കമ്പനി & ഇൻസ്റ്റിറ്റ്യൂഷൻ കസ്റ്റമൈസേഷൻ' : 'Custom Uniform Solutions' }}
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-ink-muted sm:text-sm">
                        {{ $isMl
                            ? 'നിങ്ങളുടെ സ്കൂൾ, കമ്പനി അല്ലെങ്കിൽ സ്ഥാപനത്തിന്റെ ആവശ്യങ്ങൾക്കനുസരിച്ച് ലോഗോ എംബ്രോയ്ഡറി, സൈസ് അളവുകൾ, ഫിറ്റ് എന്നിവ കസ്റ്റമൈസ് ചെയ്യാം.'
                            : 'Request uniforms tailored to your school, company, or institution requirements—including crest embroidery, monogramming, custom sizing runs, and tailored alterations.' }}
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach (($content['CUSTOMISATION']['types'] ?? []) as $type)
                            <span class="border border-border bg-canvas px-3 py-1 text-[11px] font-medium text-ink">{{ $type }}</span>
                        @endforeach
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('customisation.index') }}" class="inline-block border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink">
                            {{ $isMl ? 'കസ്റ്റമൈസേഷൻ തുടങ്ങൂ' : 'Start Customising Uniforms' }}
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($customizableUniforms->take(4) as $cProd)
                        <a href="{{ route('customisation.index', ['product' => $cProd->slug]) }}" class="group flex items-center gap-4 border border-border bg-canvas p-3.5 transition hover:border-ink">
                            <div class="h-20 w-16 shrink-0 overflow-hidden bg-surface">
                                <x-picture :src="$cProd->image" :alt="$cProd->localizedName()" sizes="120px" class="h-full w-full object-cover" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-1 font-display text-sm font-medium text-ink group-hover:text-accent-red">
                                    {{ $cProd->localizedName() }}
                                </p>
                                <p class="mt-0.5 text-xs text-ink-muted">{{ $cProd->formattedPrice() }}</p>
                                <span class="mt-1.5 inline-block text-[11px] font-semibold text-accent-red">
                                    {{ $isMl ? 'കസ്റ്റമൈസ് ചെയ്യൂ →' : 'Customise Fit & Logo →' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Call-to-Action Section --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 border border-border bg-dark-footer p-8 text-white sm:flex-row sm:items-center sm:p-12">
            <div>
                <span class="text-[11px] font-semibold tracking-[0.2em] text-accent-red uppercase">
                    {{ $isMl ? 'ബൾക്ക് & ഇൻസ്റ്റിറ്റ്യൂഷണൽ ഓർഡറുകൾ' : 'BULK & INSTITUTIONAL ORDERS' }}
                </span>
                <h2 class="mt-1.5 font-display text-2xl font-medium text-white sm:text-3xl">
                    {{ $isMl ? 'നിങ്ങളുടെ ടീമിന് യൂണിഫോമുകൾ ആവശ്യമുണ്ടോ?' : 'Outfitting a School, Team, or Organization?' }}
                </h2>
                <p class="mt-2 max-w-xl text-xs text-gray-300">
                    {{ $isMl ? 'വേഗത്തിലുള്ള ഡെലിവറിയും കസ്റ്റം സൈസിംഗും ലഭ്യമാണ്.' : 'Get dedicated sizing support, crest embroidery, and nationwide bulk dispatch.' }}
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('customisation.index') }}" class="border border-white bg-white px-6 py-2.5 text-xs font-semibold text-ink transition hover:bg-transparent hover:text-white">
                    {{ $isMl ? 'കസ്റ്റം ഓർഡർ തുടങ്ങൂ' : 'Customise Now' }}
                </a>
                <a href="{{ route('shop.index', ['category' => 'uniforms']) }}" class="border border-white/40 px-6 py-2.5 text-xs font-semibold text-white transition hover:border-white">
                    {{ $isMl ? 'യൂണിഫോം ഷോപ്പ്' : 'Browse All Uniforms' }}
                </a>
            </div>
        </div>
    </section>
</x-site-shell>
